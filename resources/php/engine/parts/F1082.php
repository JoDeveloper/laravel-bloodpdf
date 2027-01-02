<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1082 {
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
$l7 = ($__bloodpdfEngineG0 - 10544) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
namespace\__fill($__bloodpdfEngineM, ($l7 + 4632) & 0xFFFFFFFF, 0, 48);
namespace\__zero24($l7 + 4240);
namespace\__storeI64($l7 + 4232, 0);
namespace\__storeI64($l7 + 4128, 0);
namespace\__storeI64($l7 + 4136, 0);
namespace\__storeI64($l7 + 4144, 0);
namespace\__storeI64($l7 + 4152, 0);
namespace\__storeI64($l7 + 3752, 0);
namespace\__storeI64($l7 + 3760, 0);
namespace\__storeI64($l7 + 3768, 0);
namespace\__storeI64($l7 + 3776, 0);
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
if (((namespace\f21($l10, 1056051, 3)))) { goto B106; }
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
if ((((namespace\f21($l4, 1056150, 7)) === 0))) { goto B150; }
if (((namespace\f21($l4, 1051403, 7)))) { goto B99; }
$l4 = (namespace\__loadI328U($l0 + 3128));
$l2 = (namespace\__loadI328U($l0 + 3129));
$l9 = (namespace\__loadI328U($l0 + 3130));
namespace\__copy($__bloodpdfEngineM, ($l7 + 5304) & 0xFFFFFFFF, $l1, 3152);
F130::run(($l7 + 5304) & 0xFFFFFFFF);
namespace\f888($l0);
namespace\__copy($__bloodpdfEngineM, $l0, ($l7 + 5304) & 0xFFFFFFFF, 3152);
$l10 = ($l0 + 3128) & 0xFFFFFFFF;
$l12 = ($l0 + 3129) & 0xFFFFFFFF;
$l1 = ($l0 + 3130) & 0xFFFFFFFF;
goto B144;
B150:
$l9 = (namespace\__loadI328U($l0 + 3130));
$l2 = (namespace\__loadI328U($l0 + 3129));
$l4 = (namespace\__loadI328U($l0 + 3128));
F864::run(($l7 + 5304) & 0xFFFFFFFF);
namespace\f888($l0);
namespace\__copy($__bloodpdfEngineM, $l0, ($l7 + 5304) & 0xFFFFFFFF, 3152);
$l1 = ($l0 + 3130) & 0xFFFFFFFF;
$l12 = ($l0 + 3129) & 0xFFFFFFFF;
$l10 = ($l0 + 3128) & 0xFFFFFFFF;
goto B144;
B145:
$t25 = namespace\__loadI32($l4);
if (((namespace\f21((($l8 < -6917529027641081856)) ? $l4 : $t25, 1052016, 5)))) { goto B99; }
$l9 = (namespace\__loadI328U($l0 + 3130));
$l2 = (namespace\__loadI328U($l0 + 3129));
$l4 = (namespace\__loadI328U($l0 + 3128));
F1022::run(($l7 + 5304) & 0xFFFFFFFF, $l1);
namespace\f888($l0);
namespace\__copy($__bloodpdfEngineM, $l0, ($l7 + 5304) & 0xFFFFFFFF, 3152);
$l1 = ($l0 + 3130) & 0xFFFFFFFF;
$l12 = ($l0 + 3129) & 0xFFFFFFFF;
$l10 = ($l0 + 3128) & 0xFFFFFFFF;
B144:
namespace\__storeI328($l12, $l2);
namespace\__storeI328($l10, $l4);
namespace\__storeI328($l1, $l9);
goto B100;
B125:
if (((namespace\f21($l10, 1056410, 28)))) { goto B106; }
goto B101;
B124:
if (((namespace\f21($l10, 1059460, 14)))) { goto B106; }
$l2 = 0;
goto B122;
B123:
if (((namespace\f21($l10, 1054571, 9)))) { goto B106; }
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
if ((((namespace\f21(($l12) ? $l4 : $t40, 1054634, 4)) === 0))) { goto B115; }
B122:
$l9 = 0;
$t44 = (namespace\f63(1220032, $l4));
if ($t44 === 0) { goto B242; } elseif ($t44 === 1) { goto B242; } elseif ($t44 === 2) { goto B242; } elseif ($t44 === 3) { goto B242; } elseif ($t44 === 4) { goto B242; } elseif ($t44 === 5) { goto B243; } elseif ($t44 === 6) { goto B244; } elseif ($t44 === 7) { goto B244; } else { goto B99; }
B244:
$l9 = (int)((((((namespace\__loadI328U($l1 + 3079)) + 4294967293) & 0xFFFFFFFF) & 255) < 254));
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
if (((namespace\f21($l10, 1054571, 9)))) { goto B114; }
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
if ((((namespace\f21($l4, 1051403, 7)) === 0))) { goto B282; }
$l2 = (int)(((namespace\f21($l4, 1059656, 7)) === 0));
goto B272;
B283:
if (((namespace\f21($l4, 1052016, 5)))) { goto B272; }
B282:
$l2 = (namespace\__loadI328U($l1 + 3080));
B272:
namespace\__storeI328($l0 + 3080, $l2 & 1);
B114:
if ((($l9 === 0))) { goto B112; }
B113:
$l4 = 0;
$l2 = (namespace\__loadI328U($l0 + 3079));
$t65 = ($l2 + 4294967295) & 0xFFFFFFFF;
if ($t65 === 0) { goto B109; } elseif ($t65 === 1) { goto B111; } else { goto B110; }
B112:
$l4 = (namespace\__loadI328U($l0 + 3079));
if (((((57 >> ($l4 & 31)) & 1) === 0))) { goto B109; }
$l4 = ((namespace\__shru64(2203351777281, ((($l4 << (3 & 31)) & 0xFFFFFFFF)))) & 0xFFFFFFFF);
goto B109;
B111:
$l4 = 3;
goto B109;
B110:
$l4 = $l2;
B109:
namespace\__storeI328($l0 + 3079, $l4);
goto B100;
B108:
if ((((namespace\f21($l10, 1056418, 20)) === 0))) { goto B101; }
goto B106;
B107:
if (((namespace\f21($l10, 1052046, 21)))) { goto B106; }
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
if ((((namespace\f21($l4, 1054634, 4)) === 0))) { goto B348; }
goto B105;
B349:
if (((namespace\f21($l4, 1056150, 7)))) { goto B346; }
B348:
namespace\__storeI328($l0 + 2328, 0);
namespace\__storeI64($l0 + 2320, 0);
namespace\__storeI64($l0 + 2312, 0);
goto B100;
B347:
if ((((namespace\f21($l4, 1052016, 5)) === 0))) { goto B345; }
goto B105;
B346:
if (((namespace\f21($l4, 1051403, 7)))) { goto B105; }
B345:
namespace\__storeI64($l0 + 2328, (namespace\__loadI64($l1 + 2328)));
namespace\__storeI64($l0 + 2320, (namespace\__loadI64($l1 + 2320)));
namespace\__storeI64($l0 + 2312, (namespace\__loadI64($l1 + 2312)));
goto B100;
B106:
$l13 = (namespace\f325($l4, 1235928));
if (((($l13 & 1) === 0))) { goto B385; }
if (((((namespace\f325($l4, 1220656)) & 1) === 0))) { goto B390; }
if ((($l8 !== 6))) { goto B394; }
if (((namespace\f21($l10, 1051888, 6)))) { goto B394; }
if (((((namespace\f66($l4, 1220656)) & 1) === 0))) { goto B394; }
if (((namespace\f923($l4, 1245272)) & 1)) { goto B385; }
B394:
if ((((namespace\__loadI64($l0 + 1296)) < 1))) { goto B407; }
namespace\f64(($l0 + 1280) & 0xFFFFFFFF);
B407:
namespace\__store24($l0 + 1280, 0, 11, 1090524);
goto B385;
B390:
if (((((namespace\f325($l4, 1235400)) & 1) === 0))) { goto B385; }
F927::run(($l7 + 5248) & 0xFFFFFFFF, $l3, $l6);
if (((namespace\__loadI328U($l7 + 5248)))) { goto B385; }
F924::run(($l7 + 5224) & 0xFFFFFFFF, $l3);
if (((namespace\__loadI328U($l7 + 5224)))) { goto B385; }
if ((((namespace\__loadI64($l0 + 1296)) < 1))) { goto B430; }
namespace\f64(($l0 + 1280) & 0xFFFFFFFF);
B430:
namespace\__store24($l0 + 1280, 0, 7, 1090536);
B385:
$l12 = (F1083::run($l2));
$t110 = namespace\__loadI64($l0 + 1336);
if ((($l13 | ((int)(($t110 !== 0)))) & 1)) { goto B444; }
if ((((namespace\__loadI64((($l1 + 1336) & 0xFFFFFFFF))) === 0))) { goto B443; }
B444:
$l9 = (namespace\__loadI32($l1 + 1328));
$l11 = (namespace\__loadI64($l1 + 1336));
$l14 = ($l0 + 1328) & 0xFFFFFFFF;
if (((((F1084::run(1219472, $l12)) & 1) === 0))) { goto B459; }
F962::run($l14, $l2);
$l15 = (namespace\__loadI64($l4 + 16));
$t119 = namespace\__loadI64($l4 + 8);
$l16 = namespace\__add64(((($l15 < -6917529027641081856)) ? (((($l15 >> 56) & 255)) & 31) : $t119), -5);
if ((((2 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B457; }
$t121 = ($l16 & 0xFFFFFFFF);
if ($t121 === 0) { goto B470; } elseif ($t121 === 1) { goto B457; } elseif ($t121 === 2) { goto B471; } else { goto B470; }
B471:
$t122 = namespace\__loadI32($l4);
$l17 = (($l15 < -6917529027641081856)) ? $l4 : $t122;
if (((namespace\f21($l17, 1051403, 7)))) { goto B458; }
$l9 = (($l11 === 0)) ? 1299584 : $l9;
$l18 = ($l8 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === 0))) { goto B443; }
$l15 = (namespace\__loadI64((($l9 + 16) & 0xFFFFFFFF)));
$t127 = namespace\__loadI64((($l9 + 8) & 0xFFFFFFFF));
$l17 = (int)(($l15 < -6917529027641081856));
if ((((($l17) ? (((($l15 >> 56) & 255)) & 31) : $t127) !== $l8))) { goto B486; }
if ((($l8 === 0))) { goto B493; }
$t130 = namespace\__loadI32($l9);
if (((namespace\f21(($l17) ? $l9 : $t130, $l10, $l18)))) { goto B486; }
B493:
namespace\__copy($__bloodpdfEngineM, ($l7 + 5304) & 0xFFFFFFFF, $l9, 80);
F963::run(($l7 + 5304) & 0xFFFFFFFF);
$t133 = namespace\f69($l14, 80, 3197809227);
namespace\__copy($__bloodpdfEngineM, $t133, ($l7 + 5304) & 0xFFFFFFFF, 80);
B486:
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
$l9 = ($l9 + 80) & 0xFFFFFFFF;
continue 1;
}
B470:
$t134 = namespace\__loadI32($l4);
if ((((namespace\f21((($l15 < -6917529027641081856)) ? $l4 : $t134, 1052016, 5)) === 0))) { goto B443; }
goto B457;
B459:
$l9 = 1054479;
$l11 = 10;
$l15 = 13;
$l17 = 1055464;
$t137 = ($l12 + 4294967150) & 0xFFFFFFFF;
if ($t137 === 0) { goto B528; } elseif ($t137 === 1) { goto B523; } elseif ($t137 === 2) { goto B527; } elseif ($t137 === 3) { goto B526; } elseif ($t137 === 4) { goto B522; } elseif ($t137 === 5) { goto B525; } elseif ($t137 === 6) { goto B524; } else { goto B529; }
B529:
if ((($l12 === 19))) { goto B521; }
if ((($l12 !== 24))) { goto B443; }
F967::run($l14, 1241880, $l3, $l6);
goto B443;
B528:
if (((($l5 & 1) === 0))) { goto B540; }
$l9 = 1051803;
$l11 = 12;
$l15 = 11;
$l17 = 1051973;
goto B523;
B540:
$l9 = 1051973;
$l11 = 11;
$l15 = 12;
$l17 = 1051803;
goto B523;
B527:
if (((($l5 & 1) === 0))) { goto B555; }
$l9 = 1051816;
$l11 = 13;
$l15 = 12;
$l17 = 1051985;
goto B523;
B555:
$l9 = 1051985;
$l11 = 12;
$l15 = 13;
$l17 = 1051816;
goto B523;
B526:
$l9 = 1054490;
$l11 = 11;
$l15 = 14;
$l17 = 1055478;
goto B523;
B525:
if (((($l5 & 1) === 0))) { goto B576; }
$l9 = 1051824;
$l11 = 5;
$l15 = 4;
$l17 = 1051993;
goto B523;
B576:
$l9 = 1051993;
$l11 = 4;
$l15 = 5;
$l17 = 1051824;
goto B523;
B524:
$l9 = 1054498;
$l11 = 3;
$l15 = 6;
$l17 = 1055486;
B523:
namespace\__store24($l7 + 8896, 0, $l11, $l9);
namespace\__store24($l7 + 9056, 0, $l15, $l17);
F962::run($l14, ($l7 + 8896) & 0xFFFFFFFF);
F962::run($l14, ($l7 + 9056) & 0xFFFFFFFF);
namespace\f968(($l7 + 9136) & 0xFFFFFFFF, $l3);
$l15 = (namespace\__loadI64($l7 + 9152));
$l9 = (namespace\__loadI32($l7 + 9136));
$l11 = (namespace\__loadI64($l7 + 9144));
if ((namespace\__ltu64(((\is_int($v64 = $l11 + -3) ? $v64 : namespace\__add64($l11, -3))), -2))) { goto B611; }
if ((((2 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B618; }
$t148 = ($l11 & 0xFFFFFFFF);
if ($t148 === 0) { goto B622; } elseif ($t148 === 1) { goto B618; } elseif ($t148 === 2) { goto B621; } else { goto B622; }
B622:
namespace\f48(1670654724, 23);
namespace\__trap();
B621:
$l16 = (namespace\__loadI64((($l9 + 40) & 0xFFFFFFFF)));
namespace\__storeI64($l7 + 8472, $l16);
namespace\__storeI64($l7 + 8464, (namespace\__loadI64((($l9 + 32) & 0xFFFFFFFF))));
namespace\__storeI64($l7 + 8456, (namespace\__loadI64((($l9 + 24) & 0xFFFFFFFF))));
if ((($l16 > 0))) { goto B617; }
if ((($l16 === -5764607523034234880))) { goto B617; }
goto B616;
B618:
$l16 = (namespace\__loadI64($l9 + 16));
namespace\__storeI64($l7 + 8472, $l16);
namespace\__storeI64($l7 + 8464, (namespace\__loadI64($l9 + 8)));
namespace\__storeI64($l7 + 8456, (namespace\__loadI64($l9)));
if ((($l16 > 0))) { goto B617; }
if ((($l16 !== -5764607523034234880))) { goto B616; }
B617:
namespace\f115(($l7 + 8456) & 0xFFFFFFFF);
B616:
namespace\__storeI64($l7 + 5320, (namespace\__loadI64($l7 + 8472)));
namespace\__storeI64($l7 + 5312, (namespace\__loadI64($l7 + 8464)));
namespace\__storeI64($l7 + 5304, (namespace\__loadI64($l7 + 8456)));
F966::run($l14, ($l7 + 8896) & 0xFFFFFFFF, $l9, $l6);
F966::run($l14, ($l7 + 9056) & 0xFFFFFFFF, ($l7 + 5304) & 0xFFFFFFFF, $l6);
if ((((namespace\__loadI64($l7 + 5320)) < 1))) { goto B611; }
namespace\f64(($l7 + 5304) & 0xFFFFFFFF);
B611:
namespace\f315($l9, $l11, $l15);
goto B443;
B522:
F967::run($l14, 1245920, $l3, $l6);
goto B443;
B521:
F967::run($l14, 1241976, $l3, $l6);
goto B443;
B458:
if ((((namespace\f21($l17, 1056150, 7)) === 0))) { goto B443; }
B457:
F966::run($l14, $l2, $l3, $l6);
B443:
$t166 = namespace\__loadI32($l4);
$l11 = (namespace\__loadI64($l4 + 16));
$l9 = (int)(($l11 < -6917529027641081856));
$l14 = ($l9) ? $l4 : $t166;
$t168 = namespace\__loadI64($l4 + 8);
$l11 = ($l9) ? (((($l11 >> 56) & 255)) & 31) : $t168;
if ((($l11 !== 7))) { goto B696; }
if ((((namespace\f21($l14, 1051403, 7)) === 0))) { goto B694; }
if (((namespace\f21($l14, 1056150, 7)))) { goto B692; }
if ((($l12 !== 85))) { goto B695; }
goto B692;
B696:
if ((($l11 !== 5))) { goto B692; }
if (((namespace\f21($l14, 1052016, 5)))) { goto B692; }
$l15 = (\is_int($v64 = $l8 + -9) ? $v64 : namespace\__add64($l8, -9));
if ((((12 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B716; }
$t179 = ($l15 & 0xFFFFFFFF);
if ($t179 === 0) { goto B724; } elseif ($t179 === 1) { goto B716; } elseif ($t179 === 2) { goto B721; } elseif ($t179 === 3) { goto B722; } elseif ($t179 === 4) { goto B716; } elseif ($t179 === 5) { goto B723; } elseif ($t179 === 6) { goto B720; } elseif ($t179 === 7) { goto B716; } elseif ($t179 === 8) { goto B716; } elseif ($t179 === 9) { goto B716; } elseif ($t179 === 10) { goto B716; } elseif ($t179 === 11) { goto B716; } elseif ($t179 === 12) { goto B725; } else { goto B724; }
B725:
if ((((namespace\f21($l10, 1052046, 21)) === 0))) { goto B694; }
goto B716;
B724:
if ((((namespace\f21($l10, 1054571, 9)) === 0))) { goto B694; }
goto B716;
B723:
if ((((namespace\f21($l10, 1059460, 14)) === 0))) { goto B694; }
goto B716;
B722:
if ((((namespace\f21($l10, 1059485, 12)) === 0))) { goto B694; }
goto B716;
B721:
if ((((namespace\f21($l10, 1050411, 11)) === 0))) { goto B694; }
goto B716;
B720:
if ((((namespace\f21($l10, 1058812, 15)) === 0))) { goto B694; }
B716:
$t192 = F1083::run($l2);
$l9 = (F1084::run(1223432, $t192));
if ((($l12 !== 85))) { goto B693; }
if (($l9 & 1)) { goto B693; }
if (((namespace\f21($l14, 1052016, 5)))) { goto B692; }
B695:
$l9 = 0;
goto B693;
B694:
$l9 = 1;
B693:
$l17 = (F1085::run($l2));
if (((($l17 >= 0x80000000 ? $l17 - 0x100000000 : $l17) < namespace\__s32(0)))) { goto B692; }
if (((($l9 & 1) === 0))) { goto B778; }
F1086::run($l0, $l1, $l17);
goto B691;
B778:
F864::run(($l7 + 5304) & 0xFFFFFFFF);
F1086::run($l0, ($l7 + 5304) & 0xFFFFFFFF, $l17);
namespace\f888(($l7 + 5304) & 0xFFFFFFFF);
goto B691;
B692:
$l9 = 1;
if (((((namespace\f66($l2, 1242000)) & 1) === 0))) { goto B790; }
$t203 = namespace\__loadI32($l0 + 3052);
if (((F1087::run(($l0 + 2720) & 0xFFFFFFFF, ($l0 + 2736) & 0xFFFFFFFF, ($l0 + 2752) & 0xFFFFFFFF, ($l0 + 2768) & 0xFFFFFFFF, $l2, $l3, $t203, $l6, $l5)) & 1)) { goto B99; }
B790:
if ((($l8 !== 11))) { goto B800; }
if (((namespace\f21($l10, 1058722, 11)))) { goto B800; }
if (((((namespace\f66($l3, 1241568)) & 1) === 0))) { goto B799; }
if (((namespace\f325($l3, 1220008)) & 1)) { goto B799; }
$l8 = (namespace\__loadI64($l3 + 16));
namespace\__storeI64($l7 + 3328, $l8);
namespace\__storeI64($l7 + 3320, (namespace\__loadI64($l3 + 8)));
namespace\__storeI64($l7 + 3312, (namespace\__loadI64($l3)));
if ((($l8 > 0))) { goto B820; }
if ((($l8 !== -5764607523034234880))) { goto B819; }
B820:
namespace\f115(($l7 + 3312) & 0xFFFFFFFF);
B819:
$l4 = ($l0 + 1304) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 1320)) < 1))) { goto B829; }
namespace\f64($l4);
B829:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l7 + 3328)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l7 + 3320)));
namespace\__storeI64($l4, (namespace\__loadI64($l7 + 3312)));
goto B691;
B800:
if (((($l13 & 1) === 0))) { goto B843; }
$l2 = (namespace\f325($l4, 1219696));
if ((((($l12 + 4294967283) & 0xFFFFFFFF) > 4294967291))) { goto B843; }
if (((($l2 & 1) === 0))) { goto B843; }
if ((((namespace\__loadI64($l0 + 1296)) < 1))) { goto B852; }
namespace\f64(($l0 + 1280) & 0xFFFFFFFF);
B852:
namespace\__store24($l0 + 1280, 0, 8, 1090509);
B843:
if ((($l8 === 23))) { goto B865; }
if ((($l8 !== 15))) { goto B864; }
if (((namespace\f21($l10, 1054529, 15)))) { goto B864; }
goto B863;
B865:
if ((((namespace\f21($l10, 1054521, 23)) === 0))) { goto B863; }
B864:
if (((($l13 & ((int)(($l12 !== 150)))) === 0))) { goto B879; }
if (((((namespace\f325($l4, 1220872)) & 1) === 0))) { goto B879; }
F1088::run(($l7 + 5168) & 0xFFFFFFFF, $l4, 1220872);
if (((namespace\__loadI328U($l7 + 5168)))) { goto B886; }
if ((((namespace\__loadI64($l0 + 1296)) < 1))) { goto B890; }
namespace\f64(($l0 + 1280) & 0xFFFFFFFF);
B890:
namespace\__store24($l0 + 1280, 0, 11, 1090487);
goto B879;
B886:
namespace\__storeI64($l7 + 5216, (namespace\__loadI64($l7 + 5192)));
namespace\__storeI64($l7 + 5208, (namespace\__loadI64($l7 + 5184)));
namespace\__storeI64($l7 + 5200, (namespace\__loadI64($l7 + 5176)));
namespace\__storeI328($l7 + 3571, 1);
namespace\__storeI32($l7 + 3572, (namespace\__loadI32($l0 + 3052)));
F1089::run(($l7 + 5304) & 0xFFFFFFFF, ($l7 + 5200) & 0xFFFFFFFF, ($l7 + 3571) & 0xFFFFFFFF, 0, 1);
$l2 = (namespace\__loadI328U($l7 + 5304));
if ((($l2 !== 1))) { goto B912; }
namespace\__copy($__bloodpdfEngineM, ($l7 + 8456) & 0xFFFFFFFF, ($l7 + 5312) & 0xFFFFFFFF, 40);
F1090::run(($l7 + 5304) & 0xFFFFFFFF, ($l7 + 8456) & 0xFFFFFFFF);
B912:
if ((((namespace\__loadI64($l7 + 5216)) < 1))) { goto B920; }
namespace\f64(($l7 + 5200) & 0xFFFFFFFF);
B920:
if ((($l2 === 1))) { goto B879; }
if ((((namespace\__loadI64($l0 + 1296)) < 1))) { goto B928; }
namespace\f64(($l0 + 1280) & 0xFFFFFFFF);
B928:
namespace\__store24($l0 + 1280, 0, 11, 1090487);
B879:
$l9 = 0;
if (((($l12 >= 0x80000000 ? $l12 - 0x100000000 : $l12) < namespace\__s32(0)))) { goto B99; }
$t254 = $l12;
if ($t254 === 0) { goto B1151; } elseif ($t254 === 1) { goto B1251; } elseif ($t254 === 2) { goto B1152; } elseif ($t254 === 3) { goto B1153; } elseif ($t254 === 4) { goto B1250; } elseif ($t254 === 5) { goto B1250; } elseif ($t254 === 6) { goto B1249; } elseif ($t254 === 7) { goto B1248; } elseif ($t254 === 8) { goto B1154; } elseif ($t254 === 9) { goto B1247; } elseif ($t254 === 10) { goto B1247; } elseif ($t254 === 11) { goto B1247; } elseif ($t254 === 12) { goto B1247; } elseif ($t254 === 13) { goto B1246; } elseif ($t254 === 14) { goto B1155; } elseif ($t254 === 15) { goto B1246; } elseif ($t254 === 16) { goto B1246; } elseif ($t254 === 17) { goto B1246; } elseif ($t254 === 18) { goto B1246; } elseif ($t254 === 19) { goto B1245; } elseif ($t254 === 20) { goto B1247; } elseif ($t254 === 21) { goto B1247; } elseif ($t254 === 22) { goto B1247; } elseif ($t254 === 23) { goto B1247; } elseif ($t254 === 24) { goto B1245; } elseif ($t254 === 25) { goto B1247; } elseif ($t254 === 26) { goto B1247; } elseif ($t254 === 27) { goto B1247; } elseif ($t254 === 28) { goto B1247; } elseif ($t254 === 29) { goto B1156; } elseif ($t254 === 30) { goto B1244; } elseif ($t254 === 31) { goto B1244; } elseif ($t254 === 32) { goto B1244; } elseif ($t254 === 33) { goto B1244; } elseif ($t254 === 34) { goto B1157; } elseif ($t254 === 35) { goto B1243; } elseif ($t254 === 36) { goto B990; } elseif ($t254 === 37) { goto B990; } elseif ($t254 === 38) { goto B990; } elseif ($t254 === 39) { goto B1243; } elseif ($t254 === 40) { goto B1158; } elseif ($t254 === 41) { goto B993; } elseif ($t254 === 42) { goto B1159; } elseif ($t254 === 43) { goto B994; } elseif ($t254 === 44) { goto B1160; } elseif ($t254 === 45) { goto B1161; } elseif ($t254 === 46) { goto B1162; } elseif ($t254 === 47) { goto B1163; } elseif ($t254 === 48) { goto B1164; } elseif ($t254 === 49) { goto B1165; } elseif ($t254 === 50) { goto B997; } elseif ($t254 === 51) { goto B997; } elseif ($t254 === 52) { goto B1166; } elseif ($t254 === 53) { goto B1007; } elseif ($t254 === 54) { goto B1167; } elseif ($t254 === 55) { goto B1009; } elseif ($t254 === 56) { goto B1168; } elseif ($t254 === 57) { goto B1169; } elseif ($t254 === 58) { goto B1170; } elseif ($t254 === 59) { goto B1014; } elseif ($t254 === 60) { goto B1171; } elseif ($t254 === 61) { goto B1172; } elseif ($t254 === 62) { goto B1173; } elseif ($t254 === 63) { goto B1174; } elseif ($t254 === 64) { goto B1175; } elseif ($t254 === 65) { goto B1020; } elseif ($t254 === 66) { goto B1020; } elseif ($t254 === 67) { goto B1176; } elseif ($t254 === 68) { goto B1177; } elseif ($t254 === 69) { goto B1178; } elseif ($t254 === 70) { goto B1179; } elseif ($t254 === 71) { goto B1029; } elseif ($t254 === 72) { goto B1029; } elseif ($t254 === 73) { goto B1180; } elseif ($t254 === 74) { goto B1181; } elseif ($t254 === 75) { goto B1183; } elseif ($t254 === 76) { goto B1184; } elseif ($t254 === 77) { goto B1185; } elseif ($t254 === 78) { goto B1186; } elseif ($t254 === 79) { goto B1187; } elseif ($t254 === 80) { goto B1188; } elseif ($t254 === 81) { goto B1189; } elseif ($t254 === 82) { goto B1044; } elseif ($t254 === 83) { goto B1044; } elseif ($t254 === 84) { goto B1246; } elseif ($t254 === 85) { goto B1190; } elseif ($t254 === 86) { goto B1191; } elseif ($t254 === 87) { goto B1045; } elseif ($t254 === 88) { goto B1045; } elseif ($t254 === 89) { goto B1046; } elseif ($t254 === 90) { goto B1046; } elseif ($t254 === 91) { goto B1046; } elseif ($t254 === 92) { goto B1046; } elseif ($t254 === 93) { goto B1047; } elseif ($t254 === 94) { goto B1047; } elseif ($t254 === 95) { goto B1048; } elseif ($t254 === 96) { goto B1048; } elseif ($t254 === 97) { goto B1192; } elseif ($t254 === 98) { goto B1193; } elseif ($t254 === 99) { goto B1194; } elseif ($t254 === 100) { goto B1195; } elseif ($t254 === 101) { goto B1196; } elseif ($t254 === 102) { goto B1197; } elseif ($t254 === 103) { goto B1198; } elseif ($t254 === 104) { goto B1049; } elseif ($t254 === 105) { goto B1049; } elseif ($t254 === 106) { goto B1199; } elseif ($t254 === 107) { goto B1050; } elseif ($t254 === 108) { goto B1050; } elseif ($t254 === 109) { goto B1051; } elseif ($t254 === 110) { goto B1051; } elseif ($t254 === 111) { goto B1200; } elseif ($t254 === 112) { goto B1201; } elseif ($t254 === 113) { goto B1064; } elseif ($t254 === 114) { goto B1065; } elseif ($t254 === 115) { goto B1066; } elseif ($t254 === 116) { goto B1067; } elseif ($t254 === 117) { goto B1202; } elseif ($t254 === 118) { goto B1068; } elseif ($t254 === 119) { goto B1203; } elseif ($t254 === 120) { goto B1204; } elseif ($t254 === 121) { goto B1205; } elseif ($t254 === 122) { goto B1206; } elseif ($t254 === 123) { goto B1073; } elseif ($t254 === 124) { goto B1247; } elseif ($t254 === 125) { goto B1074; } elseif ($t254 === 126) { goto B1064; } elseif ($t254 === 127) { goto B1065; } elseif ($t254 === 128) { goto B1066; } elseif ($t254 === 129) { goto B1067; } elseif ($t254 === 130) { goto B1075; } elseif ($t254 === 131) { goto B1207; } elseif ($t254 === 132) { goto B1076; } elseif ($t254 === 133) { goto B1076; } elseif ($t254 === 134) { goto B1208; } elseif ($t254 === 135) { goto B1209; } elseif ($t254 === 136) { goto B1210; } elseif ($t254 === 137) { goto B1084; } elseif ($t254 === 138) { goto B1084; } elseif ($t254 === 139) { goto B1084; } elseif ($t254 === 140) { goto B1084; } elseif ($t254 === 141) { goto B1084; } elseif ($t254 === 142) { goto B1084; } elseif ($t254 === 143) { goto B1085; } elseif ($t254 === 144) { goto B1085; } elseif ($t254 === 145) { goto B1211; } elseif ($t254 === 146) { goto B1086; } elseif ($t254 === 147) { goto B1086; } elseif ($t254 === 148) { goto B1086; } elseif ($t254 === 149) { goto B1086; } elseif ($t254 === 150) { goto B1245; } elseif ($t254 === 151) { goto B1086; } elseif ($t254 === 152) { goto B1086; } elseif ($t254 === 153) { goto B1212; } elseif ($t254 === 154) { goto B1213; } elseif ($t254 === 155) { goto B1214; } elseif ($t254 === 156) { goto B1215; } elseif ($t254 === 157) { goto B1216; } elseif ($t254 === 158) { goto B1217; } elseif ($t254 === 159) { goto B1218; } elseif ($t254 === 160) { goto B1219; } elseif ($t254 === 161) { goto B1220; } elseif ($t254 === 162) { goto B1076; } elseif ($t254 === 163) { goto B1103; } elseif ($t254 === 164) { goto B1221; } elseif ($t254 === 165) { goto B1222; } elseif ($t254 === 166) { goto B1223; } elseif ($t254 === 167) { goto B1224; } elseif ($t254 === 168) { goto B1111; } elseif ($t254 === 169) { goto B1111; } elseif ($t254 === 170) { goto B1225; } elseif ($t254 === 171) { goto B1114; } elseif ($t254 === 172) { goto B1115; } elseif ($t254 === 173) { goto B1226; } elseif ($t254 === 174) { goto B1227; } elseif ($t254 === 175) { goto B1228; } elseif ($t254 === 176) { goto B1229; } elseif ($t254 === 177) { goto B1230; } elseif ($t254 === 178) { goto B1231; } elseif ($t254 === 179) { goto B1232; } elseif ($t254 === 180) { goto B1120; } elseif ($t254 === 181) { goto B1233; } elseif ($t254 === 182) { goto B1234; } elseif ($t254 === 183) { goto B1235; } elseif ($t254 === 184) { goto B1128; } elseif ($t254 === 185) { goto B1236; } elseif ($t254 === 186) { goto B1237; } elseif ($t254 === 187) { goto B1238; } elseif ($t254 === 188) { goto B1138; } elseif ($t254 === 189) { goto B1138; } elseif ($t254 === 190) { goto B1139; } elseif ($t254 === 191) { goto B1239; } elseif ($t254 === 192) { goto B1240; } elseif ($t254 === 193) { goto B1143; } elseif ($t254 === 194) { goto B1143; } elseif ($t254 === 195) { goto B1144; } elseif ($t254 === 196) { goto B1145; } elseif ($t254 === 197) { goto B1145; } elseif ($t254 === 198) { goto B1145; } elseif ($t254 === 199) { goto B1146; } elseif ($t254 === 200) { goto B1146; } elseif ($t254 === 201) { goto B1241; } elseif ($t254 === 202) { goto B99; } elseif ($t254 === 203) { goto B1242; } else { goto B99; }
B1251:
if (((namespace\f66($l4, 1219672)) & 1)) { goto B948; }
goto B947;
B1250:
$l4 = (F1091::run($l4)) & 255;
if ((($l4 === 5))) { goto B99; }
if ((($l12 !== 4))) { goto B952; }
namespace\__storeI328($l0 + 3063, $l4);
$t260 = namespace\__loadI328U($l0 + 3064);
namespace\__storeI328($l0 + 3062, ($l4) ? $l4 : $t260);
goto B691;
B1249:
$l9 = 0;
$l4 = (namespace\f63(1220080, $l4));
if (((($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) < namespace\__s32(0)))) { goto B99; }
if ((($l4 < 3))) { goto B1276; }
$l4 = (namespace\__loadI328U($l1 + 3065));
B1276:
namespace\__storeI328($l0 + 3065, $l4);
goto B691;
B1248:
if ((($l11 === 4))) { goto B954; }
goto B953;
B1247:
F927::run(($l7 + 5304) & 0xFFFFFFFF, $l3, $l6);
if ((((namespace\__loadI328U($l7 + 5304)) !== 1))) { goto B99; }
namespace\__storeI64($l7 + 5112, (namespace\__loadI64($l7 + 5328)));
namespace\__storeI64($l7 + 5104, (namespace\__loadI64($l7 + 5320)));
namespace\__storeI64($l7 + 5096, (namespace\__loadI64($l7 + 5312)));
$t271 = ($l12 + 4294967287) & 0xFFFFFFFF;
if ($t271 === 0) { goto B956; } elseif ($t271 === 1) { goto B957; } elseif ($t271 === 2) { goto B958; } elseif ($t271 === 3) { goto B959; } elseif ($t271 === 4) { goto B968; } elseif ($t271 === 5) { goto B968; } elseif ($t271 === 6) { goto B968; } elseif ($t271 === 7) { goto B968; } elseif ($t271 === 8) { goto B968; } elseif ($t271 === 9) { goto B968; } elseif ($t271 === 10) { goto B968; } elseif ($t271 === 11) { goto B960; } elseif ($t271 === 12) { goto B961; } elseif ($t271 === 13) { goto B962; } elseif ($t271 === 14) { goto B963; } elseif ($t271 === 15) { goto B968; } elseif ($t271 === 16) { goto B964; } elseif ($t271 === 17) { goto B965; } elseif ($t271 === 18) { goto B966; } elseif ($t271 === 19) { goto B967; } else { goto B968; }
B1246:
F1092::run(($l7 + 5304) & 0xFFFFFFFF, $l3, $l6, (int)(($l12 === 84)));
if ((((namespace\__loadI328U($l7 + 5304)) !== 1))) { goto B99; }
namespace\__storeI64($l7 + 5088, (namespace\__loadI64($l7 + 5328)));
namespace\__storeI64($l7 + 5080, (namespace\__loadI64($l7 + 5320)));
namespace\__storeI64($l7 + 5072, (namespace\__loadI64($l7 + 5312)));
$t277 = ($l12 + 4294967283) & 0xFFFFFFFF;
if ($t277 === 0) { goto B969; } elseif ($t277 === 1) { goto B974; } elseif ($t277 === 2) { goto B970; } elseif ($t277 === 3) { goto B971; } elseif ($t277 === 4) { goto B972; } elseif ($t277 === 5) { goto B973; } else { goto B974; }
B1245:
F1093::run(($l7 + 5304) & 0xFFFFFFFF, $l3, $l6);
namespace\__storeI64($l7 + 3168, (namespace\__loadI64($l7 + 5305)));
namespace\__storeI64($l7 + 3176, (namespace\__loadI64($l7 + 5313)));
namespace\__storeI64($l7 + 3184, (namespace\__loadI64($l7 + 5321)));
namespace\__storeI64($l7 + 3191, (namespace\__loadI64($l7 + 5328)));
namespace\__storeI64($l7 + 3144, (namespace\__loadI64($l7 + 5336)));
namespace\__storeI64($l7 + 3152, (namespace\__loadI64($l7 + 5344)));
namespace\__storeI64($l7 + 3160, (namespace\__loadI64($l7 + 5352)));
namespace\__storeI64($l7 + 3120, (namespace\__loadI64($l7 + 5360)));
namespace\__storeI64($l7 + 3128, (namespace\__loadI64($l7 + 5368)));
namespace\__storeI64($l7 + 3136, (namespace\__loadI64($l7 + 5376)));
$l4 = (namespace\__loadI328U($l7 + 5304));
namespace\__storeI64($l7 + 3112, (namespace\__loadI64($l7 + 5400)));
namespace\__storeI64($l7 + 3104, (namespace\__loadI64($l7 + 5392)));
namespace\__storeI64($l7 + 3096, (namespace\__loadI64($l7 + 5384)));
if ((($l4 !== 1))) { goto B99; }
$l4 = (($l7 + 3168) & 0xFFFFFFFF) | 7;
if ((($l12 === 19))) { goto B983; }
if ((($l12 !== 24))) { goto B984; }
namespace\__storeI64($l0 + 1736, (namespace\__loadI64($l7 + 3144)));
namespace\__storeI64($l0 + 1744, (namespace\__loadI64($l7 + 3152)));
namespace\__storeI64($l0 + 1752, (namespace\__loadI64($l7 + 3160)));
namespace\__storeI64($l0 + 1760, (namespace\__loadI64($l7 + 3120)));
namespace\__storeI64($l0 + 1768, (namespace\__loadI64($l7 + 3128)));
namespace\__storeI64($l0 + 1776, (namespace\__loadI64($l7 + 3136)));
namespace\__storeI64($l0 + 1728, (namespace\__loadI64($l4 + 16)));
namespace\__storeI64($l0 + 1720, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l0 + 1712, (namespace\__loadI64($l4)));
namespace\__storeI64($l0 + 1800, (namespace\__loadI64($l7 + 3112)));
namespace\__storeI64($l0 + 1792, (namespace\__loadI64($l7 + 3104)));
namespace\__storeI64($l0 + 1784, (namespace\__loadI64($l7 + 3096)));
goto B691;
B1244:
namespace\f968(($l7 + 8456) & 0xFFFFFFFF, $l3);
$l8 = (namespace\__loadI64($l7 + 8472));
$l4 = (namespace\__loadI32($l7 + 8456));
$l11 = (namespace\__loadI64($l7 + 8464));
if ((!namespace\__ltu64(-3, ((\is_int($v64 = $l11 + -3) ? $v64 : namespace\__add64($l11, -3)))))) { goto B985; }
F927::run(($l7 + 5304) & 0xFFFFFFFF, $l4, $l6);
if ((((namespace\__loadI328U($l7 + 5304)) !== 1))) { goto B985; }
$l19 = (namespace\__loadF64($l7 + 5320));
$l20 = (namespace\__loadF64($l7 + 5312));
$t316 = ((namespace\__loadI328U($l7 + 5328)) + 4294967295) & 0xFFFFFFFF;
if ($t316 === 0) { goto B1397; } elseif ($t316 === 1) { goto B1396; } elseif ($t316 === 2) { goto B1395; } else { goto B985; }
B1397:
$l2 = 0;
if (((((int)(($l20 < (0.0)))) === 0))) { goto B1394; }
goto B985;
B1396:
$l20 = 0.0;
if ((($l19 < (0.0)))) { goto B985; }
B1395:
$l2 = (F1094::run($l19));
B1394:
if ((($l11 !== 2))) { goto B1422; }
F927::run(($l7 + 5304) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF, $l6);
namespace\f315($l4, 2, $l8);
$l9 = 0;
if ((((namespace\__loadI328U($l7 + 5304)) !== 1))) { goto B99; }
$l21 = (namespace\__loadF64($l7 + 5320));
$l19 = (namespace\__loadF64($l7 + 5312));
$l4 = (namespace\__loadI328U($l7 + 5328));
$t326 = ($l4 + 4294967295) & 0xFFFFFFFF;
if ($t326 === 0) { goto B1421; } elseif ($t326 === 1) { goto B1420; } elseif ($t326 === 2) { goto B1419; } else { goto B99; }
B1422:
namespace\f315($l4, 1, $l8);
$t327 = ($l12 + 4294967266) & 0xFFFFFFFF;
if ($t327 === 0) { goto B1417; } elseif ($t327 === 1) { goto B1416; } elseif ($t327 === 2) { goto B1415; } else { goto B1414; }
B1421:
if ((($l19 < (0.0)))) { goto B99; }
$l22 = (($l4 === 2)) ? (0.0) : (namespace\__f32($l19));
$l4 = 0;
goto B1418;
B1420:
if ((($l21 < (0.0)))) { goto B99; }
B1419:
$l22 = (($l4 === 2)) ? (0.0) : (namespace\__f32($l19));
$l4 = (F1094::run($l21));
B1418:
$t331 = ($l12 + 4294967266) & 0xFFFFFFFF;
if ($t331 === 0) { goto B1460; } elseif ($t331 === 1) { goto B1459; } elseif ($t331 === 2) { goto B1458; } else { goto B1457; }
B1460:
namespace\__storeI3216($l0 + 816, $l4);
namespace\__storeI3216($l0 + 808, $l2);
namespace\__storeF32($l0 + 792, $l22);
goto B986;
B1459:
namespace\__storeI3216($l0 + 818, $l4);
namespace\__storeI3216($l0 + 810, $l2);
namespace\__storeF32($l0 + 796, $l22);
goto B987;
B1458:
namespace\__storeI3216($l0 + 820, $l4);
namespace\__storeI3216($l0 + 812, $l2);
namespace\__storeF32($l0 + 800, $l22);
goto B988;
B1457:
namespace\__storeI3216($l0 + 822, $l4);
namespace\__storeI3216($l0 + 814, $l2);
namespace\__storeF32($l0 + 804, $l22);
goto B989;
B1417:
namespace\__storeI3216($l0 + 816, 0);
namespace\__storeI3216($l0 + 808, $l2);
namespace\__storeI32($l0 + 792, 3212836864);
goto B986;
B1416:
namespace\__storeI3216($l0 + 818, 0);
namespace\__storeI3216($l0 + 810, $l2);
namespace\__storeI32($l0 + 796, 3212836864);
goto B987;
B1415:
namespace\__storeI3216($l0 + 820, 0);
namespace\__storeI3216($l0 + 812, $l2);
namespace\__storeI32($l0 + 800, 3212836864);
goto B988;
B1414:
namespace\__storeI3216($l0 + 822, 0);
namespace\__storeI3216($l0 + 814, $l2);
namespace\__storeI32($l0 + 804, 3212836864);
goto B989;
B1243:
namespace\__fill($__bloodpdfEngineM, ($l7 + 5304) & 0xFFFFFFFF, 0, 440);
$l23 = (namespace\__loadI32($l0 + 2552));
namespace\__storeI64($l0 + 2552, 0);
$l24 = (namespace\__loadI64($l0 + 2560));
namespace\__storeI64($l0 + 2560, 0);
$l25 = (namespace\__loadI64($l0 + 2568));
namespace\__storeI64($l0 + 2568, 0);
$l26 = ($l0 + 1080) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l7 + 10240) & 0xFFFFFFFF, $l26, 56);
$l27 = ($l0 + 1232) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l7 + 10184) & 0xFFFFFFFF, $l27, 48);
$l28 = ($l0 + 600) & 0xFFFFFFFF;
$l4 = (namespace\__loadI328U((($l0 + 3058) & 0xFFFFFFFF)));
$l2 = (namespace\__loadI3216U($l0 + 3056));
$l29 = (namespace\__loadI328U($l0 + 3133));
$l30 = (namespace\__loadI328U($l0 + 3134));
if ((((namespace\__loadI328U($l0 + 600)) !== 1))) { goto B1527; }
F131::run($l28);
B1527:
namespace\__storeI328($l0 + 600, 0);
$l31 = ($l0 + 176) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l0 + 176)) !== 1))) { goto B1535; }
F132::run($l31);
B1535:
namespace\__storeI328($l0 + 176, 0);
$l32 = ($l0 + 1016) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l0 + 1016)) !== 1))) { goto B1543; }
F555::run($l32);
B1543:
namespace\__storeI328($l0 + 1016, 0);
$l33 = ($l0 + 2528) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2544)) < 1))) { goto B1551; }
namespace\f64($l33);
B1551:
$l4 = ($l4 << (16 & 31)) & 0xFFFFFFFF;
namespace\__storeI64($l0 + 2532, 0);
namespace\__storeI32($l0 + 2528, 1098293);
namespace\__storeI64($l0 + 2540, 0);
namespace\__storeI32($l0 + 2548, 0);
$l34 = (int)(($l12 !== 39));
if (($l34)) { goto B1562; }
namespace\__storeI32($l0 + 3048, 0);
namespace\__storeI328($l7 + 8472, 0);
namespace\__storeI64($l7 + 8464, 0);
namespace\__storeI64($l7 + 8456, 0);
namespace\__storeI64($l7 + 8480, 0);
namespace\__storeI64($l7 + 8488, 0);
namespace\__storeI328($l7 + 8496, 0);
namespace\__copy($__bloodpdfEngineM, $l26, ($l7 + 8456) & 0xFFFFFFFF, 48);
namespace\__storeI328($l0 + 1128, 0);
namespace\__storeI64($l27 + 8, 0);
namespace\__storeI64($l27, 0);
namespace\__storeI64($l0 + 1256, 0);
namespace\__storeI328($l0 + 1248, 2);
namespace\__storeI64($l0 + 1264, 0);
namespace\__storeI3216($l0 + 3057, 0);
namespace\__storeI328($l0 + 3056, 0);
namespace\__storeI328($l0 + 1272, 2);
namespace\__storeI3216($l0 + 3133, 256);
B1562:
$l35 = ($l0 + 2552) & 0xFFFFFFFF;
$l36 = $l2 | $l4;
F1062::run(($l7 + 9960) & 0xFFFFFFFF, $l3, 44);
$l37 = (\is_int($v64 = $l24 + 1) ? $v64 : namespace\__add64($l24, 1));
$l38 = ((($l7 + 9056) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l39 = ((($l7 + 9136) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l40 = ($l7 + 5688) & 0xFFFFFFFF;
$l41 = ($l7 + 5632) & 0xFFFFFFFF;
$l42 = ((($l7 + 9296) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l43 = ((($l7 + 10128) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l44 = ((($l7 + 8896) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l45 = ($l7 + 5716) & 0xFFFFFFFF;
$l46 = ($l7 + 5712) & 0xFFFFFFFF;
$l47 = ($l7 + 5545) & 0xFFFFFFFF;
$l48 = ($l7 + 5544) & 0xFFFFFFFF;
$l5 = ($l7 + 8903) & 0xFFFFFFFF;
$l49 = ($l7 + 5465) & 0xFFFFFFFF;
$l50 = ((($l7 + 5304) & 0xFFFFFFFF) + 160) & 0xFFFFFFFF;
$l51 = (($l7 + 5304) & 0xFFFFFFFF) | 1;
$l17 = (($l7 + 10072) & 0xFFFFFFFF) | 4;
$l52 = ($l7 + 5664) & 0xFFFFFFFF;
$l53 = ($l7 + 5608) & 0xFFFFFFFF;
$l54 = (namespace\__loadI64($l7 + 9976));
$l55 = (namespace\__loadI64($l7 + 9968));
$l56 = (namespace\__loadI32($l7 + 9960));
$l57 = (int)(($l12 === 39));
$l58 = ($l0 + 3058) & 0xFFFFFFFF;
$l3 = ($l7 + 5738) & 0xFFFFFFFF;
$l59 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l59 === $l55))) { goto B1620; }
$l14 = 0;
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
namespace\__storeI328($l7 + 5680, 2);
namespace\__storeI328($l7 + 5656, 0);
namespace\__storeI328($l7 + 5704, 2);
namespace\__storeI328($l7 + 5464, 0);
namespace\__storeI328($l7 + 5544, 0);
namespace\__storeI328($l7 + 5304, 0);
namespace\__storeI32($l7 + 5712, 1098293);
namespace\__storeI64($l45 + 15, 0);
namespace\__storeI64($l45 + 8, 0);
namespace\__storeI64($l45, 0);
$l60 = 1;
namespace\__storeI3216($l7 + 5739, 1);
$l4 = ($l56 + (namespace\__mul32((($l59 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l61 = 0;
$l12 = 0;
if (($l57)) { goto B1649; }
$l8 = namespace\__remu64($l59, $l37);
if ((($l8 !== 0))) { goto B1653; }
namespace\__copy($__bloodpdfEngineM, $l53, ($l7 + 10240) & 0xFFFFFFFF, 56);
namespace\__copy($__bloodpdfEngineM, $l52, ($l7 + 10184) & 0xFFFFFFFF, 48);
$l12 = $l36;
$l60 = $l30;
$l61 = $l29;
goto B1652;
B1653:
$l2 = ($l23 + (namespace\__mul32((($l8 & 0xFFFFFFFF)), 440))) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, $l53, ($l2 + 4294967160) & 0xFFFFFFFF, 56);
namespace\__copy($__bloodpdfEngineM, $l52, ($l2 + 4294967216) & 0xFFFFFFFF, 48);
$l9 = ($l2 + 4294967288) & 0xFFFFFFFF;
$t354 = namespace\__loadI3216U($l9);
$t355 = namespace\__loadI328U((($l9 + 2) & 0xFFFFFFFF));
$l12 = $t354 | (($t355 << (16 & 31)) & 0xFFFFFFFF);
$l61 = (namespace\__loadI328U((($l2 + 4294967292) & 0xFFFFFFFF)));
$l60 = (namespace\__loadI328U((($l2 + 4294967291) & 0xFFFFFFFF)));
B1652:
namespace\__storeI3216($l7 + 5736, $l12);
namespace\__storeI328($l3, $l12 >> (16 & 31));
namespace\__storeI328($l7 + 5740, $l61);
namespace\__storeI328($l7 + 5739, $l60);
B1649:
$l62 = (\is_int($v64 = $l59 + 1) ? $v64 : namespace\__add64($l59, 1));
F1062::run(($l7 + 9904) & 0xFFFFFFFF, $l4, 47);
$l63 = 0;
$l64 = (namespace\__loadI64($l7 + 9920));
$l65 = (namespace\__loadI64($l7 + 9912));
$l66 = (namespace\__loadI32($l7 + 9904));
$l16 = 0;
$l11 = 0;
$l13 = 0;
$l67 = 0;
$l68 = 0;
$l1 = 0;
$l69 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l63 === $l65))) { goto B1619; }
namespace\__storeI64($l17, 0);
namespace\__storeI64($l17 + 8, 0);
namespace\__storeI32($l17 + 16, 0);
namespace\__storeI32($l7 + 10072, 1098293);
namespace\f968(($l7 + 9848) & 0xFFFFFFFF, ($l66 + (namespace\__mul32((($l63 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$l70 = (\is_int($v64 = $l63 + 1) ? $v64 : namespace\__add64($l63, 1));
$l71 = (namespace\__loadI64($l7 + 9864));
$l72 = (namespace\__loadI64($l7 + 9856));
$l8 = $l72;
$l18 = (namespace\__loadI32($l7 + 9848));
$l4 = $l18;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B1724; }
F284::run(($l7 + 224) & 0xFFFFFFFF, $l4);
$l15 = (namespace\__loadI64($l7 + 240));
namespace\__storeI64($l7 + 10032, $l15);
namespace\__storeI64($l7 + 10024, (namespace\__loadI64($l7 + 232)));
namespace\__storeI64($l7 + 10016, (namespace\__loadI64($l7 + 224)));
if (((((namespace\f66(($l7 + 10016) & 0xFFFFFFFF, 1240776)) & 1) === 0))) { goto B1735; }
if ((($l15 < 1))) { goto B1739; }
namespace\f64(($l7 + 10016) & 0xFFFFFFFF);
B1739:
F1095::run(($l7 + 200) & 0xFFFFFFFF, $l4, 0);
$l2 = (int)(($l11 < 1));
$l11 = (namespace\__loadI64($l7 + 216));
$l16 = (namespace\__loadI64($l7 + 208));
$l9 = (namespace\__loadI32($l7 + 204));
$l10 = (namespace\__loadI32($l7 + 200));
if (($l2)) { goto B1754; }
namespace\f64($l46);
B1754:
namespace\__storeI64($l7 + 5728, $l11);
namespace\__storeI64($l7 + 5720, $l16);
namespace\__storeI32($l7 + 5716, $l9);
namespace\__storeI32($l7 + 5712, $l10);
goto B1717;
B1735:
$l2 = (F1096::run(($l7 + 10016) & 0xFFFFFFFF)) & 255;
if ((($l2 === 4))) { goto B1765; }
if ((((namespace\__loadI64($l7 + 10032)) < 1))) { goto B1770; }
namespace\f64(($l7 + 10016) & 0xFFFFFFFF);
B1770:
$l9 = $l1 & 255;
$l1 = 2;
$t381 = $l9;
if ($t381 === 0) { goto B1779; } elseif ($t381 === 1) { goto B1778; } else { goto B1717; }
B1779:
$l12 = ((F1097::run($l2, $l2)) & 0xFFFFFFFF);
namespace\__storeI328($l3, $l12 >> (16 & 31));
namespace\__storeI3216($l7 + 5736, $l12);
$l1 = 1;
$l14 = $l2;
goto B1717;
B1778:
$l12 = ((F1097::run($l14, $l2)) & 0xFFFFFFFF);
namespace\__storeI328($l3, $l12 >> (16 & 31));
namespace\__storeI3216($l7 + 5736, $l12);
goto B1717;
B1765:
$l15 = (F1098::run(($l7 + 10016) & 0xFFFFFFFF));
if (((($l15 & 255) === 1))) { goto B1718; }
if (((namespace\f66(($l7 + 10016) & 0xFFFFFFFF, 1236256)) & 1)) { goto B1802; }
if (((((namespace\f66(($l7 + 10016) & 0xFFFFFFFF, 1236352)) & 1) === 0))) { goto B1801; }
B1802:
if ((((namespace\__loadI64($l7 + 10032)) < 1))) { goto B1810; }
namespace\f64(($l7 + 10016) & 0xFFFFFFFF);
B1810:
$t392 = namespace\__loadI32($l0 + 3052);
F1099::run(($l7 + 9296) & 0xFFFFFFFF, $l4, $t392, $l6);
if ((((namespace\__loadI328U($l7 + 9296)) === 0))) { goto B1717; }
namespace\__copy($__bloodpdfEngineM, $l5, $l42, 56);
if (((($l13 & 255) !== 1))) { goto B1822; }
F555::run($l48);
B1822:
$l13 = 1;
namespace\__storeI328($l7 + 5544, 1);
namespace\__copy($__bloodpdfEngineM, $l47, ($l7 + 8896) & 0xFFFFFFFF, 63);
goto B1717;
B1801:
$l2 = (namespace\__loadI32($l0 + 3052));
F1100::run(($l7 + 9136) & 0xFFFFFFFF, $l4, $l2, $l6);
if ((((namespace\__loadI328U($l7 + 9136)) === 0))) { goto B1835; }
if ((((namespace\__loadI64($l7 + 10032)) < 1))) { goto B1839; }
namespace\f64(($l7 + 10016) & 0xFFFFFFFF);
B1839:
namespace\__copy($__bloodpdfEngineM, $l5, $l39, 152);
if (((($l68 & 255) === 1))) { goto B1720; }
goto B1719;
B1835:
F1101::run(($l7 + 9056) & 0xFFFFFFFF, $l4, $l2, $l6);
if ((((namespace\__loadI328U($l7 + 9056)) === 0))) { goto B1851; }
if ((((namespace\__loadI64($l7 + 10032)) < 1))) { goto B1855; }
namespace\f64(($l7 + 10016) & 0xFFFFFFFF);
B1855:
namespace\__copy($__bloodpdfEngineM, $l5, $l38, 72);
if (((($l67 & 255) === 1))) { goto B1722; }
goto B1721;
B1851:
if (($l34)) { goto B1871; }
$l9 = (F1102::run(($l7 + 10016) & 0xFFFFFFFF)) & 255;
if ((($l9 === 3))) { goto B1874; }
if ((((namespace\__loadI64($l7 + 10032)) < 1))) { goto B1879; }
namespace\f64(($l7 + 10016) & 0xFFFFFFFF);
B1879:
$l2 = $l69 & 255;
if (($l2)) { goto B1885; }
namespace\__storeI328($l7 + 5739, $l9);
$l60 = $l9;
B1885:
namespace\__storeI328($l7 + 5740, $l9);
$l69 = ($l2 + 1) & 0xFFFFFFFF;
if (((($l69 & 255) !== $l69))) { goto B1723; }
$l61 = $l9;
goto B1717;
B1874:
$t414 = namespace\__loadI328U($l0 + 3143);
$l15 = (F1103::run($l4, $l2, $t414));
if (((($l15 & 255) !== 1))) { goto B1899; }
$l2 = (((($l15 >> 8) & 72057594037927935)) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l7 + 10032)) < 1))) { goto B1906; }
namespace\f64(($l7 + 10016) & 0xFFFFFFFF);
B1906:
namespace\__storeI32($l0 + 3048, $l2);
goto B1717;
B1899:
$l2 = 1;
$l15 = (namespace\__loadI64($l7 + 10032));
$t420 = namespace\__loadI64($l7 + 10024);
$l9 = (int)(($l15 < -6917529027641081856));
$l73 = namespace\__add64((($l9) ? (((($l15 >> 56) & 255)) & 31) : $t420), -4);
if ((((2 ^ \PHP_INT_MIN) < ($l73 ^ \PHP_INT_MIN)))) { goto B1867; }
$t422 = namespace\__loadI32($l7 + 10016);
$l9 = ($l9) ? (($l7 + 10016) & 0xFFFFFFFF) : $t422;
$t423 = ($l73 & 0xFFFFFFFF);
if ($t423 === 0) { goto B1870; } elseif ($t423 === 1) { goto B1868; } elseif ($t423 === 2) { goto B1869; } else { goto B1870; }
B1871:
if ((((namespace\__loadI64($l7 + 10032)) < 1))) { goto B1717; }
namespace\f64(($l7 + 10016) & 0xFFFFFFFF);
goto B1717;
B1870:
if (((namespace\f21($l9, 1058549, 4)))) { goto B1867; }
if ((($l15 < 1))) { goto B1717; }
namespace\f64(($l7 + 10016) & 0xFFFFFFFF);
goto B1717;
B1869:
if (((namespace\f21($l9, 1056000, 6)))) { goto B1867; }
if ((($l15 < 1))) { goto B1717; }
namespace\f64(($l7 + 10016) & 0xFFFFFFFF);
goto B1717;
B1868:
if ((((namespace\f21($l9, 1060033, 5)) === 0))) { goto B1866; }
$l2 = (int)(((namespace\f21($l9, 1056165, 5)) !== 0));
B1867:
if ((($l15 < 1))) { goto B1956; }
namespace\f64(($l7 + 10016) & 0xFFFFFFFF);
B1956:
if ((($l2 === 0))) { goto B1717; }
$t437 = namespace\__loadI32($l4);
$l15 = (namespace\__loadI64((($l4 + 16) & 0xFFFFFFFF)));
$l2 = (int)(($l15 < -6917529027641081856));
$t439 = namespace\__loadI64((($l4 + 8) & 0xFFFFFFFF));
F88::run(($l7 + 10072) & 0xFFFFFFFF, ($l2) ? $l4 : $t437, ($l2) ? (((($l15 >> 56) & 255)) & 31) : $t439, 3932425071);
namespace\f179(($l7 + 10072) & 0xFFFFFFFF, 1094853, 1, 3932425071);
goto B1717;
B1866:
if ((($l15 < 1))) { goto B1717; }
namespace\f64(($l7 + 10016) & 0xFFFFFFFF);
goto B1717;
B1724:
namespace\f315($l18, $l72, $l71);
$l8 = (namespace\__loadI64($l7 + 10088));
$t442 = namespace\__loadI64($l7 + 10080);
if (((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t442) === 0))) { goto B1979; }
if (((((int)(($l63 === 0))) === 0))) { goto B1978; }
F1104::run(($l7 + 8896) & 0xFFFFFFFF, ($l7 + 10072) & 0xFFFFFFFF, $l6, 0.0);
if ((((namespace\__loadI64($l7 + 10088)) < 1))) { goto B1988; }
namespace\f64(($l7 + 10072) & 0xFFFFFFFF);
B1988:
namespace\__storeI64($l43, (namespace\__loadI64($l44)));
namespace\__storeI64($l43 + 8, (namespace\__loadI64($l44 + 8)));
namespace\__storeI64($l43 + 16, (namespace\__loadI64($l44 + 16)));
namespace\__storeI64($l7 + 10144, (namespace\__loadI64($l7 + 8912)));
namespace\__storeI64($l7 + 10136, (namespace\__loadI64($l7 + 8904)));
namespace\__storeI64($l7 + 10128, (namespace\__loadI64($l7 + 8896)));
namespace\__copy($__bloodpdfEngineM, $l52, ($l7 + 10128) & 0xFFFFFFFF, 48);
$l63 = $l70;
continue 2;
B1979:
$l63 = $l70;
if ((($l8 < 1))) { continue 2; }
namespace\f64(($l7 + 10072) & 0xFFFFFFFF);
$l63 = $l70;
continue 2;
B1978:
F1105::run(($l7 + 8896) & 0xFFFFFFFF, ($l7 + 10072) & 0xFFFFFFFF, $l6);
if ((((namespace\__loadI64($l7 + 10088)) < 1))) { goto B2018; }
namespace\f64(($l7 + 10072) & 0xFFFFFFFF);
B2018:
namespace\__copy($__bloodpdfEngineM, $l53, ($l7 + 8896) & 0xFFFFFFFF, 56);
$l63 = $l70;
continue 2;
B1723:
namespace\f45(1966212535, 318);
namespace\__trap();
B1722:
F131::run($l50);
B1721:
$l67 = 1;
namespace\__storeI328($l7 + 5464, 1);
namespace\__copy($__bloodpdfEngineM, $l49, ($l7 + 8896) & 0xFFFFFFFF, 79);
goto B1717;
B1720:
F132::run(($l7 + 5304) & 0xFFFFFFFF);
B1719:
$l68 = 1;
namespace\__storeI328($l7 + 5304, 1);
namespace\__copy($__bloodpdfEngineM, $l51, ($l7 + 8896) & 0xFFFFFFFF, 159);
goto B1717;
B1718:
$l12 = (($l15 & 0xFFFFFFFF)) >> (8 & 31);
if ((((namespace\__loadI64($l7 + 10032)) < 1))) { goto B2046; }
namespace\f64(($l7 + 10016) & 0xFFFFFFFF);
B2046:
namespace\__storeI328($l3, $l12 >> (16 & 31));
namespace\__storeI3216($l7 + 5736, $l12);
$l1 = 2;
B1717:
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
break;
}
B1620:
namespace\f315($l56, $l55, $l54);
F133::run($l23, $l24, $l25);
goto B691;
B1619:
namespace\f315($l66, $l65, $l64);
$l4 = ((((int)((((($l11 < -6917529027641081856)) ? (((($l11 >> 56) & 255)) & 31) : $l16) !== 0))) | ((int)((($l67 & 255) !== 0)))) | ((int)((($l68 & 255) !== 0)))) | ((int)((($l13 & 255) !== 0)));
if ((($l59 === 0))) { goto B2071; }
if ((($l4 === 0))) { goto B2070; }
namespace\__copy($__bloodpdfEngineM, ($l7 + 8456) & 0xFFFFFFFF, ($l7 + 5304) & 0xFFFFFFFF, 440);
namespace\__fill($__bloodpdfEngineM, ($l7 + 5304) & 0xFFFFFFFF, 0, 440);
$t460 = namespace\f69($l35, 440, 3932425071);
namespace\__copy($__bloodpdfEngineM, $t460, ($l7 + 8456) & 0xFFFFFFFF, 440);
$l59 = $l62;
continue 1;
B2071:
if (($l57 | $l4)) { goto B2069; }
F1106::run(($l7 + 5304) & 0xFFFFFFFF);
namespace\__fill($__bloodpdfEngineM, ($l7 + 5304) & 0xFFFFFFFF, 0, 440);
$l59 = $l62;
continue 1;
B2070:
F1106::run(($l7 + 5304) & 0xFFFFFFFF);
namespace\__fill($__bloodpdfEngineM, ($l7 + 5304) & 0xFFFFFFFF, 0, 440);
$l59 = $l62;
continue 1;
B2069:
$l8 = (namespace\__loadI64($l46));
namespace\__storeI64($l46, 0);
$l11 = (namespace\__loadI64($l46 + 8));
namespace\__storeI64($l46 + 8, 0);
$l15 = (namespace\__loadI64($l46 + 16));
namespace\__storeI64($l46 + 16, 0);
namespace\__storeI64($l7 + 9808, $l15);
namespace\__storeI64($l7 + 9800, $l11);
namespace\__storeI64($l7 + 9792, $l8);
if ((((namespace\__loadI64($l0 + 2544)) < 1))) { goto B2107; }
namespace\f64($l33);
B2107:
namespace\__storeI64($l33 + 16, (namespace\__loadI64($l7 + 9808)));
namespace\__storeI64($l33 + 8, (namespace\__loadI64($l7 + 9800)));
namespace\__storeI64($l33, (namespace\__loadI64($l7 + 9792)));
namespace\__copy($__bloodpdfEngineM, ($l7 + 8896) & 0xFFFFFFFF, $l50, 80);
namespace\__fill($__bloodpdfEngineM, $l50, 0, 80);
if ((((namespace\__loadI328U($l28)) !== 1))) { goto B2121; }
F131::run($l28);
B2121:
namespace\__copy($__bloodpdfEngineM, $l28, ($l7 + 8896) & 0xFFFFFFFF, 80);
namespace\__copy($__bloodpdfEngineM, ($l7 + 8896) & 0xFFFFFFFF, ($l7 + 5304) & 0xFFFFFFFF, 160);
namespace\__fill($__bloodpdfEngineM, ($l7 + 5304) & 0xFFFFFFFF, 0, 160);
if ((((namespace\__loadI328U($l31)) !== 1))) { goto B2130; }
F132::run($l31);
B2130:
namespace\__copy($__bloodpdfEngineM, $l31, ($l7 + 8896) & 0xFFFFFFFF, 160);
namespace\__copy($__bloodpdfEngineM, ($l7 + 8896) & 0xFFFFFFFF, $l48, 64);
namespace\__fill($__bloodpdfEngineM, $l48, 0, 64);
if ((((namespace\__loadI328U($l32)) !== 1))) { goto B2139; }
F555::run($l32);
B2139:
namespace\__copy($__bloodpdfEngineM, $l32, ($l7 + 8896) & 0xFFFFFFFF, 64);
namespace\__copy($__bloodpdfEngineM, $l27, $l52, 48);
namespace\__copy($__bloodpdfEngineM, $l26, $l53, 56);
namespace\__storeI328($l58, $l12 >> (16 & 31));
namespace\__storeI3216($l0 + 3056, $l12);
namespace\__storeI328($l0 + 3134, $l60);
namespace\__storeI328($l0 + 3133, $l61);
$l59 = $l62;
continue 1;
}
B1242:
if ((($l11 !== 4))) { goto B1150; }
if ((((namespace\f21($l14, 1054634, 4)) === 0))) { goto B1149; }
goto B99;
B1241:
$l8 = (\is_int($v64 = $l11 + -11) ? $v64 : namespace\__add64($l11, -11));
if ((((2 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B99; }
$t480 = ($l8 & 0xFFFFFFFF);
if ($t480 === 0) { goto B1147; } elseif ($t480 === 1) { goto B99; } elseif ($t480 === 2) { goto B1148; } else { goto B1147; }
B1240:
if ((($l11 !== 6))) { goto B2169; }
if (((namespace\f21($l14, 1056127, 6)))) { goto B2169; }
$t484 = namespace\__loadI32($l0 + 2696);
$t485 = namespace\__loadI64($l0 + 2704);
$t486 = namespace\__loadI64($l0 + 2712);
F1037::run($t484, $t485, $t486);
namespace\__zero24($l0 + 2696);
goto B100;
B2169:
namespace\__zero24($l7 + 8456);
F1062::run(($l7 + 8896) & 0xFFFFFFFF, $l3, 44);
$l9 = ($l7 + 5312) & 0xFFFFFFFF;
$l70 = (namespace\__loadI64($l7 + 8912));
$l71 = (namespace\__loadI64($l7 + 8904));
$l8 = $l71;
$l1 = (namespace\__loadI32($l7 + 8896));
$l4 = $l1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B2204; }
namespace\f968(($l7 + 9056) & 0xFFFFFFFF, $l4);
$l11 = (namespace\__loadI64($l7 + 9072));
$l2 = (namespace\__loadI32($l7 + 9056));
$l15 = (namespace\__loadI64($l7 + 9064));
if (((((int)(($l15 === 0))) === 0))) { goto B2212; }
namespace\f315($l2, 0, $l11);
goto B2199;
B2212:
F1107::run(($l7 + 5304) & 0xFFFFFFFF, $l2);
if ((((namespace\__loadI328U($l7 + 5304)) === 0))) { goto B2225; }
$l16 = (namespace\__loadI64($l7 + 5328));
$t498 = namespace\__loadI64($l7 + 5320);
if (((((($l16 < -6917529027641081856)) ? (((($l16 >> 56) & 255)) & 31) : $t498) !== 4))) { goto B2229; }
if ((($l15 === 1))) { goto B2221; }
F284::run(($l7 + 2968) & 0xFFFFFFFF, ($l2 + 24) & 0xFFFFFFFF);
$l10 = (namespace\__loadI32($l7 + 2968));
$l12 = (namespace\__loadI32($l7 + 2972));
$l63 = (namespace\__loadI64($l7 + 2976));
$l16 = (namespace\__loadI64($l7 + 2984));
namespace\f315($l2, $l15, $l11);
namespace\__storeI64($l7 + 9152, $l16);
namespace\__storeI64($l7 + 9144, $l63);
namespace\__storeI32($l7 + 9140, $l12);
namespace\__storeI32($l7 + 9136, $l10);
$l2 = (int)(($l16 < -6917529027641081856));
$l11 = namespace\__add64((($l2) ? (((($l16 >> 56) & 255)) & 31) : $l63), -2);
if ((((1 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B2222; }
$l2 = ($l2) ? (($l7 + 9136) & 0xFFFFFFFF) : $l10;
$t506 = ($l11 & 0xFFFFFFFF);
if ($t506 === 0) { goto B2223; } elseif ($t506 === 1) { goto B2224; } else { goto B2223; }
B2229:
if ((($l16 < 1))) { goto B2225; }
namespace\f64($l9);
B2225:
namespace\f315($l2, $l15, $l11);
goto B2199;
B2224:
if (((namespace\f21($l2, 1057459, 3)))) { goto B2222; }
$l10 = 0;
if ((($l16 < 1))) { goto B2200; }
namespace\f64(($l7 + 9136) & 0xFFFFFFFF);
goto B2200;
B2223:
if ((((namespace\f21($l2, 1054987, 2)) === 0))) { goto B2201; }
B2222:
$l11 = (F1066::run(($l7 + 9136) & 0xFFFFFFFF));
$l2 = (((($l11 >> 32) & 4294967295)) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l7 + 9152)) >= 1))) { goto B2203; }
goto B2202;
B2221:
namespace\f315($l2, 1, $l11);
$l10 = 1;
goto B2200;
B2204:
namespace\f315($l1, $l71, $l70);
$l4 = (namespace\__loadI32($l7 + 8456));
$l8 = (namespace\__loadI64($l7 + 8464));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B2300; }
$l11 = (namespace\__loadI64((($l4 + 16) & 0xFFFFFFFF)));
$t520 = namespace\__loadI64((($l4 + 8) & 0xFFFFFFFF));
$l2 = (int)(($l11 < -6917529027641081856));
if ((((($l2) ? (((($l11 >> 56) & 255)) & 31) : $t520) !== 4))) { goto B2298; }
$t522 = namespace\__loadI32($l4);
$l2 = ($l2) ? $l4 : $t522;
if (((namespace\f21($l2, 1055385, 4)))) { goto B2309; }
namespace\__storeI328($l0 + 3127, (int)(((namespace\__loadI32((($l4 + 24) & 0xFFFFFFFF))) !== 0)));
B2309:
if (((namespace\f21($l2, 1060746, 4)))) { goto B2299; }
if ((((namespace\__loadI32((($l4 + 24) & 0xFFFFFFFF))) === 0))) { goto B2299; }
namespace\__storeI328($l0 + 3127, 2);
goto B2298;
B2300:
$t530 = namespace\__loadI32($l0 + 2696);
$t531 = namespace\__loadI64($l0 + 2704);
$t532 = namespace\__loadI64($l0 + 2712);
F1037::run($t530, $t531, $t532);
namespace\__storeI64($l0 + 2712, (namespace\__loadI64($l7 + 8472)));
namespace\__storeI64($l0 + 2704, (namespace\__loadI64($l7 + 8464)));
namespace\__storeI64($l0 + 2696, (namespace\__loadI64($l7 + 8456)));
goto B100;
B2299:
if ((((namespace\f21($l2, 1060968, 4)) === 0))) { goto B2339; }
if (((namespace\f21($l2, 1054559, 4)))) { goto B2298; }
namespace\__storeI328($l0 + 3125, (int)(((namespace\__loadI32((($l4 + 24) & 0xFFFFFFFF))) !== 0)));
goto B2298;
B2339:
namespace\__storeI328($l0 + 3126, (int)(((namespace\__loadI32((($l4 + 24) & 0xFFFFFFFF))) === 0)));
B2298:
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l4 = ($l4 + 32) & 0xFFFFFFFF;
continue 1;
}
B2203:
namespace\f64(($l7 + 9136) & 0xFFFFFFFF);
B2202:
$l10 = ((($l11 & 255) === 0)) ? 1 : $l2;
goto B2200;
B2201:
$l10 = 1;
if ((($l16 < 1))) { goto B2200; }
namespace\f64(($l7 + 9136) & 0xFFFFFFFF);
B2200:
$l2 = (F247::run(($l7 + 8456) & 0xFFFFFFFF, 32, 2145620787));
namespace\__storeI32($l2 + 24, $l10);
namespace\__storeI64($l2 + 16, (namespace\__loadI64($l9 + 16)));
namespace\__storeI64($l2 + 8, (namespace\__loadI64($l9 + 8)));
namespace\__storeI64($l2, (namespace\__loadI64($l9)));
B2199:
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
B1239:
$l8 = (\is_int($v64 = $l11 + -3) ? $v64 : namespace\__add64($l11, -3));
if ((((1 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B99; }
$t548 = ($l8 & 0xFFFFFFFF);
if ($t548 === 0) { goto B1142; } elseif ($t548 === 1) { goto B1141; } else { goto B1142; }
B1238:
if ((($l11 === 6))) { goto B1134; }
if ((($l11 === 12))) { goto B1135; }
goto B1133;
B1237:
$t552 = (namespace\f63(1220536, $l4));
if ($t552 === 0) { goto B1130; } elseif ($t552 === 1) { goto B1131; } else { goto B99; }
B1236:
F1108::run(($l7 + 3752) & 0xFFFFFFFF, $l3);
$l15 = (namespace\__loadI64($l7 + 3768));
$l8 = (namespace\__loadI64($l7 + 3760));
$l4 = (namespace\__loadI32($l7 + 3752));
if ((((namespace\__loadI328U($l7 + 3776)) === 0))) { goto B1129; }
$l2 = (namespace\__loadI32($l7 + 3756));
$t559 = namespace\__loadI32($l0 + 2624);
$t560 = namespace\__loadI64($l0 + 2632);
$t561 = namespace\__loadI64($l0 + 2640);
F911::run($t559, $t560, $t561);
namespace\__storeI64($l0 + 2640, $l15);
namespace\__storeI64($l0 + 2632, $l8);
namespace\__storeI32($l0 + 2628, $l2);
namespace\__storeI32($l0 + 2624, $l4);
goto B100;
B1235:
$t563 = (namespace\f63(1219768, $l4));
if ($t563 === 0) { goto B1125; } elseif ($t563 === 1) { goto B1126; } elseif ($t563 === 2) { goto B1127; } else { goto B99; }
B1234:
$t565 = (namespace\f63(1220248, $l4));
if ($t565 === 0) { goto B1122; } elseif ($t565 === 1) { goto B1123; } elseif ($t565 === 2) { goto B1124; } else { goto B99; }
B1233:
namespace\f968(($l7 + 3784) & 0xFFFFFFFF, $l4);
$l11 = (namespace\__loadI64($l7 + 3792));
if (((((int)(($l11 === 0))) === 0))) { goto B1121; }
$t568 = namespace\__loadI32($l7 + 3784);
$t569 = namespace\__loadI64($l7 + 3800);
namespace\f315($t568, 0, $t569);
goto B99;
B1232:
$l4 = (F1109::run($l4)) & 255;
if ((($l4 === 16))) { goto B99; }
namespace\__storeI328($l0 + 3068, $l4);
goto B100;
B1231:
$t572 = namespace\__loadI32($l0 + 3052);
F1110::run(($l7 + 3856) & 0xFFFFFFFF, $l3, $t572, $l6);
if ((((namespace\__loadI328U($l7 + 3856)) === 0))) { goto B99; }
$l4 = ($l0 + 1952) & 0xFFFFFFFF;
$l2 = ($l7 + 3864) & 0xFFFFFFFF;
if (((((int)(((namespace\__loadI64($l0 + 1968)) === 0))) === 0))) { goto B1119; }
goto B1118;
B1230:
namespace\f968(($l7 + 3888) & 0xFFFFFFFF, $l4);
$l1 = (namespace\__loadI32($l7 + 3888));
$l11 = (namespace\__loadI64($l7 + 3896));
if ((!namespace\__ltu64(((\is_int($v64 = $l11 + -3) ? $v64 : namespace\__add64($l11, -3))), -2))) { goto B1117; }
$t580 = namespace\__loadI64($l7 + 3904);
namespace\f315($l1, $l11, $t580);
goto B99;
B1229:
namespace\f65(($l7 + 2824) & 0xFFFFFFFF, $l3);
$l15 = (namespace\__loadI64($l7 + 2840));
namespace\__storeI64($l7 + 5320, $l15);
namespace\__storeI64($l7 + 5312, (namespace\__loadI64($l7 + 2832)));
namespace\__storeI64($l7 + 5304, (namespace\__loadI64($l7 + 2824)));
F284::run(($l7 + 2800) & 0xFFFFFFFF, ($l7 + 5304) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l7 + 2816));
$l11 = (namespace\__loadI64($l7 + 2808));
$l2 = (namespace\__loadI32($l7 + 2804));
$l4 = (namespace\__loadI32($l7 + 2800));
if ((($l15 < 1))) { goto B2486; }
namespace\f64(($l7 + 5304) & 0xFFFFFFFF);
B2486:
namespace\__storeI32($l7 + 8460, $l2);
namespace\__storeI32($l7 + 8456, $l4);
namespace\__storeI64($l7 + 8472, $l8);
namespace\__storeI64($l7 + 8464, $l11);
$l2 = (int)(($l8 < -6917529027641081856));
if ((((($l2) ? (((($l8 >> 56) & 255)) & 31) : $l11) !== 4))) { goto B2496; }
if (((namespace\f21(($l2) ? (($l7 + 8456) & 0xFFFFFFFF) : $l4, 1058549, 4)))) { goto B2496; }
$l4 = 0;
if ((($l8 >= 1))) { goto B2504; }
goto B2495;
B2504:
namespace\f64(($l7 + 8456) & 0xFFFFFFFF);
goto B2495;
B2496:
namespace\f968(($l7 + 9136) & 0xFFFFFFFF, ($l7 + 8456) & 0xFFFFFFFF);
if ((($l8 < 1))) { goto B2513; }
namespace\f64(($l7 + 8456) & 0xFFFFFFFF);
B2513:
$l4 = (namespace\__loadI32($l7 + 9136));
$l8 = (namespace\__loadI64($l7 + 9144));
if ((namespace\__ltu64(((\is_int($v64 = $l8 + -4) ? $v64 : namespace\__add64($l8, -4))), -3))) { goto B1116; }
F1111::run(($l7 + 2784) & 0xFFFFFFFF, $l4);
if ((((namespace\__loadI64($l7 + 2784)) !== 1))) { goto B1116; }
$l15 = (namespace\__loadI64($l7 + 2792));
$l11 = $l15;
if ((!((1 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B2531; }
F1111::run(($l7 + 2768) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l7 + 2768)) !== 1))) { goto B1116; }
$l11 = (namespace\__loadI64($l7 + 2776));
if ((($l8 !== 3))) { goto B2531; }
F1111::run(($l7 + 2752) & 0xFFFFFFFF, ($l4 + 48) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l7 + 2752));
$t606 = namespace\__loadI64($l7 + 9152);
namespace\f315($l4, 3, $t606);
$l4 = 1;
if ((($l8 !== 1))) { goto B99; }
goto B2495;
B2531:
$t608 = namespace\__loadI64($l7 + 9152);
namespace\f315($l4, $l8, $t608);
$l4 = 1;
B2495:
namespace\__storeI64($l0 + 976, $l11);
namespace\__storeI64($l0 + 968, $l15);
$l9 = 1;
namespace\__storeI328($l0 + 960, 1);
namespace\__storeI328($l0 + 952, $l4);
goto B99;
B1228:
namespace\__fill($__bloodpdfEngineM, ($l7 + 5304) & 0xFFFFFFFF, 0, 48);
namespace\f65(($l7 + 2728) & 0xFFFFFFFF, $l3);
$l15 = (namespace\__loadI64($l7 + 2744));
namespace\__storeI64($l7 + 8472, $l15);
namespace\__storeI64($l7 + 8464, (namespace\__loadI64($l7 + 2736)));
namespace\__storeI64($l7 + 8456, (namespace\__loadI64($l7 + 2728)));
F284::run(($l7 + 2704) & 0xFFFFFFFF, ($l7 + 8456) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l7 + 2720));
$l11 = (namespace\__loadI64($l7 + 2712));
$l2 = (namespace\__loadI32($l7 + 2708));
$l4 = (namespace\__loadI32($l7 + 2704));
if ((($l15 < 1))) { goto B2581; }
namespace\f64(($l7 + 8456) & 0xFFFFFFFF);
B2581:
namespace\__storeI32($l7 + 9140, $l2);
namespace\__storeI32($l7 + 9136, $l4);
namespace\__storeI64($l7 + 9152, $l8);
namespace\__storeI64($l7 + 9144, $l11);
$l2 = (int)(($l8 < -6917529027641081856));
if ((((($l2) ? (((($l8 >> 56) & 255)) & 31) : $l11) !== 4))) { goto B2591; }
if (((namespace\f21(($l2) ? (($l7 + 9136) & 0xFFFFFFFF) : $l4, 1058549, 4)))) { goto B2591; }
$l4 = 0;
$l2 = 2;
if ((($l8 >= 1))) { goto B2600; }
goto B2590;
B2600:
namespace\f64(($l7 + 9136) & 0xFFFFFFFF);
goto B2590;
B2591:
namespace\f968(($l7 + 8896) & 0xFFFFFFFF, ($l7 + 9136) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l7 + 9152)) < 1))) { goto B2609; }
namespace\f64(($l7 + 9136) & 0xFFFFFFFF);
B2609:
$l4 = (namespace\__loadI32($l7 + 8896));
$l11 = (namespace\__loadI64($l7 + 8904));
$l8 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
if ((((3 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B2621; }
$t626 = ($l8 & 0xFFFFFFFF);
if ($t626 === 0) { goto B2628; } elseif ($t626 === 1) { goto B2627; } elseif ($t626 === 2) { goto B2621; } elseif ($t626 === 3) { goto B2620; } else { goto B2628; }
B2628:
F922::run(($l7 + 2608) & 0xFFFFFFFF, $l4);
$l8 = (namespace\__loadI64($l7 + 2616));
$l11 = (namespace\__loadI64($l7 + 2608));
$t629 = namespace\__loadI64($l7 + 8912);
namespace\f315($l4, 1, $t629);
if ((($l11 !== 1))) { goto B103; }
$l4 = 1;
$l2 = 2;
goto B2590;
B2627:
$l2 = ($l7 + 5328) & 0xFFFFFFFF;
if (((((namespace\f341(1235352, $l4)) & 1) === 0))) { goto B2648; }
$l8 = (namespace\__loadI64($l4 + 16));
namespace\__storeI64($l7 + 5320, $l8);
namespace\__storeI64($l7 + 5312, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l7 + 5304, (namespace\__loadI64($l4)));
if ((($l8 > 0))) { goto B2660; }
if ((($l8 !== -5764607523034234880))) { goto B2659; }
B2660:
namespace\f115(($l7 + 5304) & 0xFFFFFFFF);
B2659:
namespace\__storeI64($l2 + 16, (namespace\__loadI64((($l4 + 40) & 0xFFFFFFFF))));
namespace\__storeI64($l2 + 8, (namespace\__loadI64((($l4 + 32) & 0xFFFFFFFF))));
namespace\__storeI64($l2, (namespace\__loadI64((($l4 + 24) & 0xFFFFFFFF))));
$l8 = (namespace\__loadI64($l7 + 5344));
if ((($l8 > 0))) { goto B2647; }
if ((($l8 === -5764607523034234880))) { goto B2647; }
goto B2646;
B2648:
$l9 = ($l4 + 24) & 0xFFFFFFFF;
if (((((namespace\f341(1235352, $l9)) & 1) === 0))) { goto B2619; }
$l8 = (namespace\__loadI64($l9 + 16));
namespace\__storeI64($l7 + 5320, $l8);
namespace\__storeI64($l7 + 5312, (namespace\__loadI64($l9 + 8)));
namespace\__storeI64($l7 + 5304, (namespace\__loadI64($l9)));
if ((($l8 > 0))) { goto B2694; }
if ((($l8 !== -5764607523034234880))) { goto B2693; }
B2694:
namespace\f115(($l7 + 5304) & 0xFFFFFFFF);
B2693:
namespace\__storeI64($l2 + 16, (namespace\__loadI64($l4 + 16)));
namespace\__storeI64($l2 + 8, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l2, (namespace\__loadI64($l4)));
$l8 = (namespace\__loadI64($l7 + 5344));
if ((($l8 > 0))) { goto B2647; }
if ((($l8 !== -5764607523034234880))) { goto B2646; }
B2647:
namespace\f115($l2);
B2646:
$t657 = namespace\__loadI64($l7 + 8912);
namespace\f315($l4, 2, $t657);
namespace\__storeI32($l7 + 9296, (namespace\__loadI32($l7 + 5304)));
namespace\__storeI64($l7 + 9056, (namespace\__loadI64($l2)));
namespace\__storeI64($l7 + 9064, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l7 + 9072, (namespace\__loadI64($l2 + 16)));
$l16 = (namespace\__loadI64($l7 + 5312));
$l11 = (namespace\__loadI64($l7 + 5320));
F922::run(($l7 + 2624) & 0xFFFFFFFF, ($l7 + 9056) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l7 + 2632));
$l15 = (namespace\__loadI64($l7 + 2624));
if ((((namespace\__loadI64($l7 + 9072)) < 1))) { goto B2736; }
namespace\f64(($l7 + 9056) & 0xFFFFFFFF);
B2736:
if ((($l15 !== 1))) { goto B2742; }
$l4 = (int)(($l11 < -6917529027641081856));
$l15 = ($l4) ? (((($l11 >> 56) & 255)) & 31) : $l16;
if ((($l15 !== 1))) { goto B2745; }
$t670 = namespace\__loadI32($l7 + 9296);
if ((((namespace\__loadI328U((($l4) ? (($l7 + 9296) & 0xFFFFFFFF) : $t670))) !== 122))) { goto B2745; }
$l4 = 1;
$l2 = 2;
if ((($l11 < 1))) { goto B2617; }
namespace\f64(($l7 + 5304) & 0xFFFFFFFF);
goto B2590;
B2745:
$l4 = 0;
$l19 = (F211::run((\unpack('e', \pack('q', $l8))[1]) * (0.017453292519943295)));
if ((($l15 !== 1))) { goto B2764; }
$t676 = namespace\__loadI32($l7 + 9296);
$l4 = (int)(((namespace\__loadI328U(((($l11 < -6917529027641081856)) ? (($l7 + 9296) & 0xFFFFFFFF) : $t676))) === 120));
B2764:
if ((($l11 < 1))) { goto B2771; }
namespace\f64(($l7 + 5304) & 0xFFFFFFFF);
B2771:
$l20 = ($l4) ? $l19 : (1.0);
$l8 = ($l4) ? 4607182418800017408 : (\unpack('q', \pack('e', $l19))[1]);
$l2 = 1;
$l4 = 1;
goto B2590;
B2742:
if ((($l11 < 1))) { goto B103; }
namespace\f64(($l7 + 5304) & 0xFFFFFFFF);
goto B103;
B2621:
$t680 = namespace\__loadI64($l7 + 8912);
namespace\f315($l4, $l11, $t680);
goto B103;
B2620:
F925::run(($l7 + 2688) & 0xFFFFFFFF, $l4);
if ((((namespace\__loadI64($l7 + 2688)) === 1))) { goto B2618; }
$t683 = namespace\__loadI64($l7 + 8912);
namespace\f315($l4, 4, $t683);
goto B103;
B2619:
$t684 = namespace\__loadI64($l7 + 8912);
namespace\f315($l4, 2, $t684);
goto B103;
B2618:
$l11 = (namespace\__loadI64($l7 + 2696));
F925::run(($l7 + 2672) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l7 + 2672)) === 1))) { goto B2806; }
$t688 = namespace\__loadI64($l7 + 8912);
namespace\f315($l4, 4, $t688);
goto B103;
B2806:
$l15 = (namespace\__loadI64($l7 + 2680));
F925::run(($l7 + 2656) & 0xFFFFFFFF, ($l4 + 48) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l7 + 2656)) !== 1))) { goto B2818; }
$l20 = (namespace\__loadF64($l7 + 2664));
F922::run(($l7 + 2640) & 0xFFFFFFFF, ($l4 + 72) & 0xFFFFFFFF);
$l19 = (namespace\__loadF64($l7 + 2648));
$l8 = (namespace\__loadI64($l7 + 2640));
$t695 = namespace\__loadI64($l7 + 8912);
namespace\f315($l4, 4, $t695);
if ((($l8 === 1))) { goto B2817; }
goto B103;
B2818:
$t697 = namespace\__loadI64($l7 + 8912);
namespace\f315($l4, 4, $t697);
goto B103;
B2817:
$l8 = 0;
$l4 = 1;
$l2 = 2;
if (((($l11 & 9223372036854775807) !== 0))) { goto B2617; }
if (((($l15 & 9223372036854775807) !== 0))) { goto B2617; }
if ((($l20 == (0.0)))) { goto B2617; }
$l8 = \unpack('q', \pack('e', ((($l20 < (0.0))) ? (-$l19) : $l19)))[1];
goto B2590;
B2617:
B2590:
namespace\__storeF64($l0 + 912, $l20);
namespace\__storeI64($l0 + 904, $l8);
namespace\__storeI328($l0 + 896, $l2);
namespace\__storeI328($l0 + 888, $l4);
goto B100;
B1227:
namespace\f65(($l7 + 2584) & 0xFFFFFFFF, $l3);
$l11 = (namespace\__loadI64($l7 + 2600));
namespace\__storeI64($l7 + 8472, $l11);
namespace\__storeI64($l7 + 8464, (namespace\__loadI64($l7 + 2592)));
namespace\__storeI64($l7 + 8456, (namespace\__loadI64($l7 + 2584)));
F284::run(($l7 + 2560) & 0xFFFFFFFF, ($l7 + 8456) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l7 + 2576));
namespace\__storeI64($l7 + 9152, $l8);
$l15 = (namespace\__loadI64($l7 + 2568));
namespace\__storeI64($l7 + 9144, $l15);
namespace\__storeI32($l7 + 9140, (namespace\__loadI32($l7 + 2564)));
$l2 = (namespace\__loadI32($l7 + 2560));
namespace\__storeI32($l7 + 9136, $l2);
$l4 = 0;
$l9 = (int)(($l8 < -6917529027641081856));
if ((((($l9) ? (((($l8 >> 56) & 255)) & 31) : $l15) !== 4))) { goto B2879; }
$l4 = (int)(((namespace\f21(($l9) ? (($l7 + 9136) & 0xFFFFFFFF) : $l2, 1058549, 4)) === 0));
B2879:
if ((($l8 < 1))) { goto B2886; }
namespace\f64(($l7 + 9136) & 0xFFFFFFFF);
B2886:
if ((($l4 === 0))) { goto B2893; }
$l4 = 0;
if ((($l11 >= 1))) { goto B2897; }
goto B2892;
B2897:
namespace\f64(($l7 + 8456) & 0xFFFFFFFF);
goto B2892;
B2893:
namespace\f968(($l7 + 8896) & 0xFFFFFFFF, ($l7 + 8456) & 0xFFFFFFFF);
if ((($l11 < 1))) { goto B2906; }
namespace\f64(($l7 + 8456) & 0xFFFFFFFF);
B2906:
$l11 = (namespace\__loadI64($l7 + 8912));
$l4 = (namespace\__loadI32($l7 + 8896));
$l8 = (namespace\__loadI64($l7 + 8904));
if ((!namespace\__ltu64(-4, ((\is_int($v64 = $l8 + -4) ? $v64 : namespace\__add64($l8, -4)))))) { goto B2891; }
F927::run(($l7 + 5304) & 0xFFFFFFFF, $l4, $l6);
if ((((namespace\__loadI328U($l7 + 5304)) !== 1))) { goto B2891; }
$l21 = (namespace\__loadF64($l7 + 5312));
$l19 = 0.0;
$l20 = 0.0;
$l2 = (namespace\__loadI328U($l7 + 5328));
$t722 = ($l2 + 4294967295) & 0xFFFFFFFF;
if ($t722 === 0) { goto B2927; } elseif ($t722 === 1) { goto B2928; } elseif ($t722 === 2) { goto B2928; } else { goto B2891; }
B2928:
$l20 = (namespace\__loadF64($l7 + 5320));
B2927:
$l74 = (($l2 === 2)) ? (0.0) : $l21;
$l21 = 0.0;
if ((($l8 === 1))) { goto B2939; }
F927::run(($l7 + 5304) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF, $l6);
if ((((namespace\__loadI328U($l7 + 5304)) !== 1))) { goto B2891; }
$l19 = (namespace\__loadF64($l7 + 5312));
$l21 = 0.0;
$l2 = (namespace\__loadI328U($l7 + 5328));
$t729 = ($l2 + 4294967295) & 0xFFFFFFFF;
if ($t729 === 0) { goto B2949; } elseif ($t729 === 1) { goto B2950; } elseif ($t729 === 2) { goto B2950; } else { goto B2891; }
B2950:
$l21 = (namespace\__loadF64($l7 + 5320));
B2949:
$l19 = (($l2 === 2)) ? (0.0) : $l19;
if ((($l8 !== 3))) { goto B2939; }
F927::run(($l7 + 5304) & 0xFFFFFFFF, ($l4 + 48) & 0xFFFFFFFF, $l6);
namespace\f315($l4, 3, $l11);
$l4 = 1;
if ((((namespace\__loadI328U($l7 + 5304)) !== 1))) { goto B103; }
if ((((namespace\__loadI328U($l7 + 5328)) !== 1))) { goto B103; }
goto B2892;
B2939:
namespace\f315($l4, $l8, $l11);
$l4 = 1;
B2892:
namespace\__storeF64($l0 + 864, $l21);
namespace\__storeF64($l0 + 856, $l20);
namespace\__storeF64($l0 + 848, $l19);
namespace\__storeF64($l0 + 840, $l74);
namespace\__storeI328($l0 + 832, 0);
namespace\__storeI328($l0 + 824, $l4);
goto B100;
B2891:
namespace\f315($l4, $l8, $l11);
goto B103;
B1226:
F1112::run(($l7 + 2544) & 0xFFFFFFFF, $l3);
if ((((namespace\__loadI64($l7 + 2544)) !== 1))) { goto B99; }
namespace\__storeI64($l0 + 2984, (namespace\__loadI64($l7 + 2552)));
goto B100;
B1225:
$t740 = (namespace\f63(1220584, $l4));
if ($t740 === 0) { goto B1112; } elseif ($t740 === 1) { goto B1112; } elseif ($t740 === 2) { goto B1113; } elseif ($t740 === 3) { goto B1113; } else { goto B99; }
B1224:
namespace\f968(($l7 + 3936) & 0xFFFFFFFF, $l4);
$l10 = (namespace\__loadI32($l7 + 3936));
$l15 = (namespace\__loadI64($l7 + 3944));
if (((((int)(($l15 === 0))) === 0))) { goto B1110; }
$t744 = namespace\__loadI64($l7 + 3952);
namespace\f315($l10, 0, $t744);
goto B99;
B1223:
F1062::run(($l7 + 4056) & 0xFFFFFFFF, $l3, 47);
$l4 = (namespace\__loadI32($l7 + 4056));
$l8 = (namespace\__loadI64($l7 + 4064));
if ((!namespace\__ltu64(((\is_int($v64 = $l8 + -3) ? $v64 : namespace\__add64($l8, -3))), -2))) { goto B1109; }
$t748 = namespace\__loadI64($l7 + 4072);
namespace\f315($l4, $l8, $t748);
goto B99;
B1222:
if ((($l11 === 4))) { goto B1108; }
goto B1107;
B1221:
$t751 = (namespace\f63(1220488, $l4));
if ($t751 === 0) { goto B1104; } elseif ($t751 === 1) { goto B1105; } elseif ($t751 === 2) { goto B1106; } else { goto B99; }
B1220:
$t753 = (namespace\f63(1220464, $l4));
if ($t753 === 0) { goto B1101; } elseif ($t753 === 1) { goto B1102; } else { goto B99; }
B1219:
$t755 = (namespace\f63(1220608, $l4));
if ($t755 === 0) { goto B1099; } elseif ($t755 === 1) { goto B1100; } else { goto B99; }
B1218:
$t757 = (namespace\f63(1220728, $l4));
if ($t757 === 0) { goto B1097; } elseif ($t757 === 1) { goto B1098; } else { goto B99; }
B1217:
$l9 = (F1113::run($l0, $l4, $l3, 0, $l6));
goto B99;
B1216:
$t760 = (namespace\f63(1220512, $l4));
if ($t760 === 0) { goto B1095; } elseif ($t760 === 1) { goto B1096; } else { goto B99; }
B1215:
namespace\f968(($l7 + 4184) & 0xFFFFFFFF, $l4);
$l4 = (namespace\__loadI32($l7 + 4184));
$l8 = (namespace\__loadI64($l7 + 4192));
if ((!namespace\__ltu64(((\is_int($v64 = $l8 + -3) ? $v64 : namespace\__add64($l8, -3))), -2))) { goto B1094; }
$t764 = namespace\__loadI64($l7 + 4200);
namespace\f315($l4, $l8, $t764);
goto B99;
B1214:
namespace\f65(($l7 + 2360) & 0xFFFFFFFF, $l3);
namespace\__storeI64($l7 + 5320, (namespace\__loadI64($l7 + 2376)));
namespace\__storeI64($l7 + 5312, (namespace\__loadI64($l7 + 2368)));
namespace\__storeI64($l7 + 5304, (namespace\__loadI64($l7 + 2360)));
F284::run(($l7 + 2336) & 0xFFFFFFFF, ($l7 + 5304) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l7 + 2352));
namespace\__storeI64($l7 + 8472, $l8);
namespace\__storeI64($l7 + 8464, (namespace\__loadI64($l7 + 2344)));
namespace\__storeI64($l7 + 8456, (namespace\__loadI64($l7 + 2336)));
$l4 = (namespace\f325(($l7 + 8456) & 0xFFFFFFFF, 1221720));
if ((($l8 < 1))) { goto B3077; }
namespace\f64(($l7 + 8456) & 0xFFFFFFFF);
B3077:
if (((($l4 & 1) === 0))) { goto B3083; }
F1062::run(($l7 + 9136) & 0xFFFFFFFF, ($l7 + 5304) & 0xFFFFFFFF, 47);
if ((((namespace\__loadI64($l7 + 5320)) < 1))) { goto B3087; }
namespace\f64(($l7 + 5304) & 0xFFFFFFFF);
B3087:
$l4 = (namespace\__loadI32($l7 + 9136));
$l8 = (namespace\__loadI64($l7 + 9144));
if ((($l8 === 2))) { goto B3082; }
$t779 = namespace\__loadI64($l7 + 9152);
namespace\f315($l4, $l8, $t779);
goto B1182;
B3083:
if ((((namespace\__loadI64($l7 + 5320)) < 1))) { goto B3103; }
namespace\f64(($l7 + 5304) & 0xFFFFFFFF);
B3103:
$l9 = 0;
if (((((F1114::run($l0, $l3, $l6)) & 1) === 0))) { goto B99; }
namespace\__storeI328($l0 + 3117, 0);
$l4 = ($l0 + 2240) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2256)) === 0))) { goto B3115; }
namespace\f80((namespace\__loadI6432U($l4)));
B3115:
namespace\__zero24($l4);
$l4 = ($l0 + 2264) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2280)) === 0))) { goto B3126; }
namespace\f80((namespace\__loadI6432U($l4)));
B3126:
namespace\__zero24($l4);
goto B1137;
B3082:
namespace\f65(($l7 + 2312) & 0xFFFFFFFF, $l4);
namespace\__storeI64($l7 + 8912, (namespace\__loadI64($l7 + 2328)));
namespace\__storeI64($l7 + 8904, (namespace\__loadI64($l7 + 2320)));
namespace\__storeI64($l7 + 8896, (namespace\__loadI64($l7 + 2312)));
namespace\f65(($l7 + 2288) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF);
namespace\__storeI64($l7 + 9072, (namespace\__loadI64($l7 + 2304)));
namespace\__storeI64($l7 + 9064, (namespace\__loadI64($l7 + 2296)));
namespace\__storeI64($l7 + 9056, (namespace\__loadI64($l7 + 2288)));
$t796 = namespace\__loadI64($l7 + 9152);
namespace\f315($l4, 2, $t796);
F284::run(($l7 + 2264) & 0xFFFFFFFF, ($l7 + 8896) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l7 + 2280));
namespace\__storeI64($l7 + 9312, $l8);
namespace\__storeI64($l7 + 9304, (namespace\__loadI64($l7 + 2272)));
namespace\__storeI64($l7 + 9296, (namespace\__loadI64($l7 + 2264)));
F284::run(($l7 + 2240) & 0xFFFFFFFF, ($l7 + 9056) & 0xFFFFFFFF);
$l11 = (namespace\__loadI64($l7 + 2256));
namespace\__storeI64($l7 + 10256, $l11);
namespace\__storeI64($l7 + 10248, (namespace\__loadI64($l7 + 2248)));
namespace\__storeI64($l7 + 10240, (namespace\__loadI64($l7 + 2240)));
$t803 = namespace\__loadI32($l0 + 2192);
$t804 = namespace\__loadI64($l0 + 2200);
$t805 = namespace\__loadI64($l0 + 2208);
F1115::run($t803, $t804, $t805);
namespace\__zero24($l0 + 2192);
if (((((namespace\f325(($l7 + 9296) & 0xFFFFFFFF, 1221720)) & 1) === 0))) { goto B3177; }
if ((($l11 < 1))) { goto B3181; }
namespace\f64(($l7 + 10240) & 0xFFFFFFFF);
B3181:
$l4 = (namespace\f325(($l7 + 9296) & 0xFFFFFFFF, 1221696));
if ((($l8 < 1))) { goto B3188; }
namespace\f64(($l7 + 9296) & 0xFFFFFFFF);
B3188:
namespace\__storeI328($l0 + 3117, ($l4 & 1) ? 2 : 0);
namespace\__storeI64($l7 + 10184, 0);
namespace\__storeI64($l7 + 10192, 0);
namespace\__storeI64($l7 + 10200, 0);
namespace\f968(($l7 + 10128) & 0xFFFFFFFF, ($l7 + 8896) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l7 + 8912)) < 1))) { goto B3198; }
namespace\f64(($l7 + 8896) & 0xFFFFFFFF);
B3198:
$l16 = (namespace\__loadI64($l7 + 10144));
$l63 = (namespace\__loadI64($l7 + 10136));
$l11 = $l63;
$l12 = (namespace\__loadI32($l7 + 10128));
$l4 = $l12;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === 0))) { goto B3216; }
F284::run(($l7 + 2168) & 0xFFFFFFFF, $l4);
$l8 = (namespace\__loadI64($l7 + 2184));
namespace\__storeI64($l7 + 10144, $l8);
$l15 = (namespace\__loadI64($l7 + 2176));
namespace\__storeI64($l7 + 10136, $l15);
namespace\__storeI32($l7 + 10132, (namespace\__loadI32($l7 + 2172)));
$l9 = (namespace\__loadI32($l7 + 2168));
namespace\__storeI32($l7 + 10128, $l9);
$l2 = 1;
$l10 = (int)(($l8 < -6917529027641081856));
$l15 = namespace\__add64((($l10) ? (((($l8 >> 56) & 255)) & 31) : $l15), -5);
if ((((4 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B3215; }
$t822 = ($l15 & 0xFFFFFFFF);
if ($t822 === 0) { goto B3237; } elseif ($t822 === 1) { goto B3215; } elseif ($t822 === 2) { goto B3215; } elseif ($t822 === 3) { goto B3215; } elseif ($t822 === 4) { goto B3236; } else { goto B3237; }
B3237:
$l2 = (int)(((namespace\f21(($l10) ? (($l7 + 10128) & 0xFFFFFFFF) : $l9, 1058290, 5)) !== 0));
goto B3215;
B3236:
if (((namespace\f21(($l10) ? (($l7 + 10128) & 0xFFFFFFFF) : $l9, 1050390, 9)))) { goto B3215; }
if ((($l8 < 1))) { goto B3214; }
namespace\f64(($l7 + 10128) & 0xFFFFFFFF);
goto B3214;
B3216:
namespace\f315($l12, $l63, $l16);
$l4 = (namespace\__loadI32($l7 + 10184));
$l8 = (namespace\__loadI64($l7 + 10192));
F706::run(($l7 + 2144) & 0xFFFFFFFF, (($l8 === 0)) ? 1299584 : $l4, $l8);
$l8 = (namespace\__loadI64($l7 + 2160));
namespace\__storeI64($l7 + 10088, $l8);
$l11 = (namespace\__loadI64($l7 + 2152));
namespace\__storeI64($l7 + 10080, $l11);
namespace\__storeI64($l7 + 10072, (namespace\__loadI64($l7 + 2144)));
if ((((namespace\__loadI64($l7 + 10200)) === 0))) { goto B3267; }
namespace\f80($l4);
B3267:
if (((((int)((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l11) === 0))) === 0))) { goto B3274; }
if ((($l8 < 1))) { goto B3277; }
namespace\f64(($l7 + 10072) & 0xFFFFFFFF);
B3277:
namespace\__zero24($l7 + 10016);
goto B3273;
B3274:
F1116::run(($l7 + 10016) & 0xFFFFFFFF, ($l7 + 10072) & 0xFFFFFFFF, $l6);
if ((($l8 <= 0))) { goto B3273; }
namespace\f64(($l7 + 10072) & 0xFFFFFFFF);
B3273:
$l4 = ($l0 + 2240) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2256)) === 0))) { goto B3293; }
namespace\f80((namespace\__loadI6432U($l4)));
B3293:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l7 + 10032)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l7 + 10024)));
namespace\__storeI64($l4, (namespace\__loadI64($l7 + 10016)));
$l4 = ($l0 + 2264) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2280)) === 0))) { goto B3307; }
namespace\f80((namespace\__loadI6432U($l4)));
B3307:
namespace\__zero24($l4);
$l4 = ($l0 + 2096) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2112)) === 0))) { goto B3318; }
namespace\f80((namespace\__loadI6432U($l4)));
B3318:
namespace\__zero24($l4);
F1116::run(($l7 + 9960) & 0xFFFFFFFF, ($l7 + 9056) & 0xFFFFFFFF, $l6);
if ((((namespace\__loadI64($l7 + 9072)) < 1))) { goto B3329; }
namespace\f64(($l7 + 9056) & 0xFFFFFFFF);
B3329:
$l4 = ($l0 + 2072) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2088)) === 0))) { goto B3336; }
namespace\f80((namespace\__loadI6432U($l4)));
B3336:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l7 + 9976)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l7 + 9968)));
namespace\__storeI64($l4, (namespace\__loadI64($l7 + 9960)));
goto B1137;
B3215:
if ((($l8 < 1))) { goto B3351; }
namespace\f64(($l7 + 10128) & 0xFFFFFFFF);
B3351:
if ((($l2 === 0))) { goto B3214; }
if ((((namespace\__loadI64($l7 + 10192)) === 0))) { goto B3358; }
namespace\f95(($l7 + 10184) & 0xFFFFFFFF, 32);
B3358:
$t861 = namespace\__loadI32($l4);
$l8 = (namespace\__loadI64((($l4 + 16) & 0xFFFFFFFF)));
$l2 = (int)(($l8 < -6917529027641081856));
$t863 = namespace\__loadI64((($l4 + 8) & 0xFFFFFFFF));
namespace\f94(($l7 + 10184) & 0xFFFFFFFF, ($l2) ? $l4 : $t861, ($l2) ? (((($l8 >> 56) & 255)) & 31) : $t863);
B3214:
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
B3177:
if ((($l8 < 1))) { goto B3376; }
namespace\f64(($l7 + 9296) & 0xFFFFFFFF);
B3376:
if (((((namespace\f325(($l7 + 10240) & 0xFFFFFFFF, 1221720)) & 1) === 0))) { goto B3381; }
$l4 = (namespace\f325(($l7 + 10240) & 0xFFFFFFFF, 1221696));
if ((($l11 < 1))) { goto B3387; }
namespace\f64(($l7 + 10240) & 0xFFFFFFFF);
B3387:
namespace\__storeI328($l0 + 3117, ($l4 & 1) ? 3 : 1);
namespace\__storeI64($l7 + 10184, 0);
namespace\__storeI64($l7 + 10192, 0);
namespace\__storeI64($l7 + 10200, 0);
namespace\f968(($l7 + 10128) & 0xFFFFFFFF, ($l7 + 9056) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l7 + 9072)) < 1))) { goto B3397; }
namespace\f64(($l7 + 9056) & 0xFFFFFFFF);
B3397:
$l16 = (namespace\__loadI64($l7 + 10144));
$l63 = (namespace\__loadI64($l7 + 10136));
$l11 = $l63;
$l12 = (namespace\__loadI32($l7 + 10128));
$l4 = $l12;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === 0))) { goto B3415; }
F284::run(($l7 + 2216) & 0xFFFFFFFF, $l4);
$l8 = (namespace\__loadI64($l7 + 2232));
namespace\__storeI64($l7 + 10144, $l8);
$l15 = (namespace\__loadI64($l7 + 2224));
namespace\__storeI64($l7 + 10136, $l15);
namespace\__storeI32($l7 + 10132, (namespace\__loadI32($l7 + 2220)));
$l9 = (namespace\__loadI32($l7 + 2216));
namespace\__storeI32($l7 + 10128, $l9);
$l2 = 1;
$l10 = (int)(($l8 < -6917529027641081856));
$l15 = namespace\__add64((($l10) ? (((($l8 >> 56) & 255)) & 31) : $l15), -5);
if ((((4 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B3414; }
$t880 = ($l15 & 0xFFFFFFFF);
if ($t880 === 0) { goto B3436; } elseif ($t880 === 1) { goto B3414; } elseif ($t880 === 2) { goto B3414; } elseif ($t880 === 3) { goto B3414; } elseif ($t880 === 4) { goto B3435; } else { goto B3436; }
B3436:
$l2 = (int)(((namespace\f21(($l10) ? (($l7 + 10128) & 0xFFFFFFFF) : $l9, 1058290, 5)) !== 0));
goto B3414;
B3435:
if (((namespace\f21(($l10) ? (($l7 + 10128) & 0xFFFFFFFF) : $l9, 1050390, 9)))) { goto B3414; }
if ((($l8 < 1))) { goto B3413; }
namespace\f64(($l7 + 10128) & 0xFFFFFFFF);
goto B3413;
B3415:
namespace\f315($l12, $l63, $l16);
$l4 = (namespace\__loadI32($l7 + 10184));
$l8 = (namespace\__loadI64($l7 + 10192));
F706::run(($l7 + 2192) & 0xFFFFFFFF, (($l8 === 0)) ? 1299584 : $l4, $l8);
$l8 = (namespace\__loadI64($l7 + 2208));
namespace\__storeI64($l7 + 10088, $l8);
$l11 = (namespace\__loadI64($l7 + 2200));
namespace\__storeI64($l7 + 10080, $l11);
namespace\__storeI64($l7 + 10072, (namespace\__loadI64($l7 + 2192)));
if ((((namespace\__loadI64($l7 + 10200)) === 0))) { goto B3466; }
namespace\f80($l4);
B3466:
if (((((int)((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l11) === 0))) === 0))) { goto B3473; }
if ((($l8 < 1))) { goto B3476; }
namespace\f64(($l7 + 10072) & 0xFFFFFFFF);
B3476:
namespace\__zero24($l7 + 10016);
goto B3472;
B3473:
F1116::run(($l7 + 10016) & 0xFFFFFFFF, ($l7 + 10072) & 0xFFFFFFFF, $l6);
if ((($l8 <= 0))) { goto B3472; }
namespace\f64(($l7 + 10072) & 0xFFFFFFFF);
B3472:
$l4 = ($l0 + 2264) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2280)) === 0))) { goto B3492; }
namespace\f80((namespace\__loadI6432U($l4)));
B3492:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l7 + 10032)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l7 + 10024)));
namespace\__storeI64($l4, (namespace\__loadI64($l7 + 10016)));
$l4 = ($l0 + 2240) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2256)) === 0))) { goto B3506; }
namespace\f80((namespace\__loadI6432U($l4)));
B3506:
namespace\__zero24($l4);
F1116::run(($l7 + 9960) & 0xFFFFFFFF, ($l7 + 8896) & 0xFFFFFFFF, $l6);
if ((((namespace\__loadI64($l7 + 8912)) < 1))) { goto B3517; }
namespace\f64(($l7 + 8896) & 0xFFFFFFFF);
B3517:
$l4 = ($l0 + 2096) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2112)) === 0))) { goto B3524; }
namespace\f80((namespace\__loadI6432U($l4)));
B3524:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l7 + 9976)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l7 + 9968)));
namespace\__storeI64($l4, (namespace\__loadI64($l7 + 9960)));
$l4 = ($l0 + 2072) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2088)) === 0))) { goto B3538; }
namespace\f80((namespace\__loadI6432U($l4)));
B3538:
namespace\__zero24($l4);
goto B1137;
B3414:
if ((($l8 < 1))) { goto B3550; }
namespace\f64(($l7 + 10128) & 0xFFFFFFFF);
B3550:
if ((($l2 === 0))) { goto B3413; }
if ((((namespace\__loadI64($l7 + 10192)) === 0))) { goto B3557; }
namespace\f95(($l7 + 10184) & 0xFFFFFFFF, 32);
B3557:
$t919 = namespace\__loadI32($l4);
$l8 = (namespace\__loadI64((($l4 + 16) & 0xFFFFFFFF)));
$l2 = (int)(($l8 < -6917529027641081856));
$t921 = namespace\__loadI64((($l4 + 8) & 0xFFFFFFFF));
namespace\f94(($l7 + 10184) & 0xFFFFFFFF, ($l2) ? $l4 : $t919, ($l2) ? (((($l8 >> 56) & 255)) & 31) : $t921);
B3413:
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
B3381:
if ((($l11 < 1))) { goto B3575; }
namespace\f64(($l7 + 10240) & 0xFFFFFFFF);
B3575:
if ((((namespace\__loadI64($l7 + 9072)) < 1))) { goto B3580; }
namespace\f64(($l7 + 9056) & 0xFFFFFFFF);
B3580:
if ((((namespace\__loadI64($l7 + 8912)) < 1))) { goto B1182; }
namespace\f64(($l7 + 8896) & 0xFFFFFFFF);
goto B1182;
B1213:
$l9 = (F1114::run($l0, $l3, $l6));
goto B99;
B1212:
$l8 = (\is_int($v64 = $l11 + -4) ? $v64 : namespace\__add64($l11, -4));
if ((!((2 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B3596; }
$l8 = (\is_int($v64 = $l11 + -16) ? $v64 : namespace\__add64($l11, -16));
if ((((3 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B1087; }
$t930 = ($l8 & 0xFFFFFFFF);
if ($t930 === 0) { goto B1089; } elseif ($t930 === 1) { goto B1087; } elseif ($t930 === 2) { goto B1087; } elseif ($t930 === 3) { goto B1091; } else { goto B1089; }
B3596:
$t931 = ($l8 & 0xFFFFFFFF);
if ($t931 === 0) { goto B1093; } elseif ($t931 === 1) { goto B1087; } elseif ($t931 === 2) { goto B1092; } else { goto B1093; }
B1211:
F1108::run(($l7 + 4232) & 0xFFFFFFFF, $l3);
namespace\__storeI64($l7 + 4224, (namespace\__loadI64($l7 + 4248)));
namespace\__storeI64($l7 + 4216, (namespace\__loadI64($l7 + 4240)));
namespace\__storeI64($l7 + 4208, (namespace\__loadI64($l7 + 4232)));
$l4 = (namespace\__loadI328U($l7 + 4256));
$t936 = namespace\__loadI32($l0 + 2168);
$t937 = namespace\__loadI64($l0 + 2176);
$t938 = namespace\__loadI64($l0 + 2184);
F911::run($t936, $t937, $t938);
namespace\__storeI328($l0 + 3110, $l4);
namespace\__storeI64($l0 + 2184, (namespace\__loadI64($l7 + 4224)));
namespace\__storeI64($l0 + 2176, (namespace\__loadI64($l7 + 4216)));
namespace\__storeI64($l0 + 2168, (namespace\__loadI64($l7 + 4208)));
goto B100;
B1210:
$t943 = (namespace\f63(1219936, $l4));
if ($t943 === 0) { goto B1082; } elseif ($t943 === 1) { goto B1083; } else { goto B99; }
B1209:
namespace\__storeI64($l7 + 5304, 0);
namespace\__storeI64($l7 + 5312, 0);
namespace\__storeI64($l7 + 5320, 0);
namespace\f968(($l7 + 8456) & 0xFFFFFFFF, $l3);
$l15 = (namespace\__loadI64($l7 + 8472));
$l16 = (namespace\__loadI64($l7 + 8464));
$l8 = $l16;
$l2 = (namespace\__loadI32($l7 + 8456));
$l4 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B3647; }
F1117::run(($l7 + 2080) & 0xFFFFFFFF, $l4, $l6);
if ((((namespace\__loadI64($l7 + 2080)) !== 1))) { goto B3653; }
$l11 = (namespace\__loadI64($l7 + 2088));
namespace\__storeI64((namespace\f69(($l7 + 5304) & 0xFFFFFFFF, 8, 1499350083)), $l11);
B3653:
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
B3647:
namespace\f315($l2, $l16, $l15);
$l8 = (namespace\__loadI64($l7 + 5320));
$l4 = (namespace\__loadI32($l7 + 5304));
$l11 = (namespace\__loadI64($l7 + 5312));
if ((((1 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B1080; }
$t956 = ($l11 & 0xFFFFFFFF);
if ($t956 === 0) { goto B1081; } elseif ($t956 === 1) { goto B1079; } else { goto B1081; }
B1208:
$t958 = (namespace\f63(1220848, $l4));
if ($t958 === 0) { goto B1077; } elseif ($t958 === 1) { goto B1078; } else { goto B99; }
B1207:
namespace\__storeI64($l7 + 8456, 0);
namespace\__storeI64($l7 + 8464, 0);
namespace\__storeI64($l7 + 8472, 0);
namespace\__storeI64($l7 + 5304, 0);
namespace\__storeI64($l7 + 5312, 0);
namespace\__storeI64($l7 + 5320, 0);
namespace\__storeI64($l7 + 5328, 0);
namespace\f65(($l7 + 2008) & 0xFFFFFFFF, $l3);
$l11 = (namespace\__loadI64($l7 + 2024));
namespace\__storeI64($l7 + 9152, $l11);
$l16 = (namespace\__loadI64($l7 + 2016));
namespace\__storeI64($l7 + 9144, $l16);
namespace\__storeI64($l7 + 9136, (namespace\__loadI64($l7 + 2008)));
F284::run(($l7 + 1984) & 0xFFFFFFFF, ($l7 + 9136) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l7 + 2000));
namespace\__storeI64($l7 + 10144, $l8);
$l15 = (namespace\__loadI64($l7 + 1992));
namespace\__storeI64($l7 + 10136, $l15);
namespace\__storeI32($l7 + 10132, (namespace\__loadI32($l7 + 1988)));
$l2 = (namespace\__loadI32($l7 + 1984));
namespace\__storeI32($l7 + 10128, $l2);
$l4 = 0;
$l9 = (int)(($l8 < -6917529027641081856));
if ((((($l9) ? (((($l8 >> 56) & 255)) & 31) : $l15) !== 4))) { goto B3712; }
$l4 = (int)(((namespace\f21(($l9) ? (($l7 + 10128) & 0xFFFFFFFF) : $l2, 1058549, 4)) === 0));
B3712:
if ((($l8 < 1))) { goto B3719; }
namespace\f64(($l7 + 10128) & 0xFFFFFFFF);
B3719:
if (($l4)) { goto B3727; }
if (((((($l11 < -6917529027641081856)) ? (((($l11 >> 56) & 255)) & 31) : $l16) !== 0))) { goto B3726; }
B3727:
if ((($l11 < 1))) { goto B3733; }
namespace\f64(($l7 + 9136) & 0xFFFFFFFF);
B3733:
namespace\__zero24($l7 + 10072);
goto B3725;
B3726:
F1062::run(($l7 + 8896) & 0xFFFFFFFF, ($l7 + 9136) & 0xFFFFFFFF, 44);
if ((($l11 < 1))) { goto B3744; }
namespace\f64(($l7 + 9136) & 0xFFFFFFFF);
B3744:
$l4 = (namespace\__loadI32($l7 + 8896));
$l70 = (namespace\__loadI64($l7 + 8904));
$l11 = $l70;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === 0))) { goto B3754; }
namespace\f65(($l7 + 1960) & 0xFFFFFFFF, $l4);
$l8 = (namespace\__loadI64($l7 + 1976));
namespace\__storeI64($l7 + 9072, $l8);
$l15 = (namespace\__loadI64($l7 + 1968));
namespace\__storeI64($l7 + 9064, $l15);
namespace\__storeI64($l7 + 9056, (namespace\__loadI64($l7 + 1960)));
if (((((int)((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l15) === 0))) === 0))) { goto B3769; }
if ((($l8 < 1))) { goto B3768; }
namespace\f64(($l7 + 9056) & 0xFFFFFFFF);
goto B3768;
B3769:
F1118::run(($l7 + 1944) & 0xFFFFFFFF, ($l7 + 9056) & 0xFFFFFFFF, 1245176);
if ((((namespace\__loadI64($l7 + 1944)) !== 0))) { goto B3780; }
$l15 = (namespace\__loadI64($l7 + 1952));
namespace\f67(($l7 + 1920) & 0xFFFFFFFF, ($l7 + 9056) & 0xFFFFFFFF, 0, $l15);
namespace\__storeI64($l7 + 10256, (namespace\__loadI64($l7 + 1936)));
namespace\__storeI64($l7 + 10248, (namespace\__loadI64($l7 + 1928)));
namespace\__storeI64($l7 + 10240, (namespace\__loadI64($l7 + 1920)));
namespace\f65(($l7 + 1896) & 0xFFFFFFFF, ($l7 + 10240) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l7 + 1912));
namespace\__storeI64($l7 + 10536, $l8);
$l16 = (namespace\__loadI64($l7 + 1904));
namespace\__storeI64($l7 + 10528, $l16);
namespace\__storeI64($l7 + 10520, (namespace\__loadI64($l7 + 1896)));
if ((((namespace\__loadI64($l7 + 10256)) < 1))) { goto B3802; }
namespace\f64(($l7 + 10240) & 0xFFFFFFFF);
B3802:
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : namespace\__add64($l15, 1));
if ((($l15 === 0))) { goto B3724; }
$l63 = (namespace\__loadI64($l7 + 9072));
$t994 = namespace\__loadI64($l7 + 9064);
namespace\f67(($l7 + 1872) & 0xFFFFFFFF, ($l7 + 9056) & 0xFFFFFFFF, $l15, (($l63 < -6917529027641081856)) ? (((($l63 >> 56) & 255)) & 31) : $t994);
$l15 = (namespace\__loadI64($l7 + 1888));
$l63 = (namespace\__loadI64($l7 + 1880));
$l2 = (namespace\__loadI32($l7 + 1876));
$l9 = (namespace\__loadI32($l7 + 1872));
if ((((namespace\__loadI64($l7 + 9072)) < 1))) { goto B3823; }
namespace\f64(($l7 + 9056) & 0xFFFFFFFF);
B3823:
namespace\__storeI64($l7 + 10200, $l15);
namespace\__storeI64($l7 + 10192, $l63);
namespace\__storeI32($l7 + 10188, $l2);
namespace\__storeI32($l7 + 10184, $l9);
namespace\f65(($l7 + 1848) & 0xFFFFFFFF, ($l7 + 10184) & 0xFFFFFFFF);
$l15 = (namespace\__loadI64($l7 + 1864));
$l63 = (namespace\__loadI64($l7 + 1856));
$l2 = (namespace\__loadI32($l7 + 1852));
$l9 = (namespace\__loadI32($l7 + 1848));
if ((((namespace\__loadI64($l7 + 10200)) < 1))) { goto B3842; }
namespace\f64(($l7 + 10184) & 0xFFFFFFFF);
B3842:
namespace\__storeI64($l7 + 9312, $l15);
namespace\__storeI64($l7 + 9304, $l63);
namespace\__storeI32($l7 + 9300, $l2);
namespace\__storeI32($l7 + 9296, $l9);
F1108::run(($l7 + 5304) & 0xFFFFFFFF, ($l7 + 9296) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l7 + 9312)) < 1))) { goto B3853; }
namespace\f64(($l7 + 9296) & 0xFFFFFFFF);
B3853:
$l10 = (namespace\__loadI32($l7 + 5308));
$l9 = (namespace\__loadI32($l7 + 5304));
namespace\__storeI64($l7 + 5304, 0);
$l15 = (namespace\__loadI64($l7 + 5312));
namespace\__storeI64($l7 + 5312, 0);
$l63 = (namespace\__loadI64($l7 + 5320));
namespace\__storeI64($l7 + 5320, 0);
if (((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l16) === 0))) { goto B3779; }
if ((((namespace\__loadI328U($l7 + 5328)) === 0))) { goto B3778; }
$l2 = (namespace\f69(($l7 + 8456) & 0xFFFFFFFF, 48, 4168146017));
namespace\__storeI64($l2 + 40, $l63);
namespace\__storeI64($l2 + 32, $l15);
namespace\__storeI32($l2 + 28, $l10);
namespace\__storeI32($l2 + 24, $l9);
namespace\__storeI64($l2 + 16, (namespace\__loadI64($l7 + 10536)));
namespace\__storeI64($l2 + 8, (namespace\__loadI64($l7 + 10528)));
namespace\__storeI64($l2, (namespace\__loadI64($l7 + 10520)));
goto B3768;
B3780:
if ((((namespace\__loadI64($l7 + 9072)) < 1))) { goto B3768; }
namespace\f64(($l7 + 9056) & 0xFFFFFFFF);
goto B3768;
B3779:
F911::run($l9, $l15, $l63);
if ((($l8 < 1))) { goto B3768; }
namespace\f64(($l7 + 10520) & 0xFFFFFFFF);
goto B3768;
B3778:
F911::run($l9, $l15, $l63);
if ((($l8 < 1))) { goto B3768; }
namespace\f64(($l7 + 10520) & 0xFFFFFFFF);
B3768:
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
B3754:
$t1024 = namespace\__loadI32($l7 + 8896);
$t1025 = namespace\__loadI64($l7 + 8912);
namespace\f315($t1024, $l70, $t1025);
namespace\__storeI64($l7 + 10088, (namespace\__loadI64($l7 + 8472)));
namespace\__storeI64($l7 + 10080, (namespace\__loadI64($l7 + 8464)));
namespace\__storeI64($l7 + 10072, (namespace\__loadI64($l7 + 8456)));
B3725:
$t1029 = namespace\__loadI32($l0 + 2384);
$t1030 = namespace\__loadI64($l0 + 2392);
$t1031 = namespace\__loadI64($l0 + 2400);
F1119::run($t1029, $t1030, $t1031);
namespace\__storeI64($l0 + 2400, (namespace\__loadI64($l7 + 10088)));
namespace\__storeI64($l0 + 2392, (namespace\__loadI64($l7 + 10080)));
namespace\__storeI64($l0 + 2384, (namespace\__loadI64($l7 + 10072)));
$l9 = 1;
goto B99;
B3724:
namespace\f45(2084073008, 50);
namespace\__trap();
B1206:
$t1036 = (namespace\f63(1220344, $l4));
if ($t1036 === 0) { goto B1071; } elseif ($t1036 === 1) { goto B1072; } else { goto B99; }
B1205:
namespace\__fill($__bloodpdfEngineM, ($l7 + 8456) & 0xFFFFFFFF, 0, 72);
namespace\__fill($__bloodpdfEngineM, ($l7 + 9136) & 0xFFFFFFFF, 0, 72);
namespace\f65(($l7 + 1800) & 0xFFFFFFFF, $l3);
namespace\__storeI64($l7 + 9072, (namespace\__loadI64($l7 + 1816)));
namespace\__storeI64($l7 + 9064, (namespace\__loadI64($l7 + 1808)));
namespace\__storeI64($l7 + 9056, (namespace\__loadI64($l7 + 1800)));
F284::run(($l7 + 1776) & 0xFFFFFFFF, ($l7 + 9056) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l7 + 1792));
namespace\__storeI64($l7 + 9312, $l8);
$l11 = (namespace\__loadI64($l7 + 1784));
namespace\__storeI64($l7 + 9304, $l11);
namespace\__storeI32($l7 + 9300, (namespace\__loadI32($l7 + 1780)));
$l4 = (namespace\__loadI32($l7 + 1776));
namespace\__storeI32($l7 + 9296, $l4);
$l2 = (int)(($l8 < -6917529027641081856));
$l11 = ($l2) ? (((($l8 >> 56) & 255)) & 31) : $l11;
if ((($l11 !== 4))) { goto B3966; }
if (((namespace\f21(($l2) ? (($l7 + 9296) & 0xFFFFFFFF) : $l4, 1058549, 4)))) { goto B3966; }
if ((($l8 < 1))) { goto B3965; }
namespace\f64(($l7 + 9296) & 0xFFFFFFFF);
goto B3965;
B3966:
if ((($l8 < 1))) { goto B3979; }
namespace\f64(($l7 + 9296) & 0xFFFFFFFF);
B3979:
if ((($l11 !== 0))) { goto B3964; }
B3965:
$l1 = 0;
if ((((namespace\__loadI64($l7 + 9072)) < 1))) { goto B3963; }
namespace\f64(($l7 + 9056) & 0xFFFFFFFF);
goto B3963;
B3964:
namespace\f968(($l7 + 10240) & 0xFFFFFFFF, ($l7 + 9056) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l7 + 9072)) < 1))) { goto B3995; }
namespace\f64(($l7 + 9056) & 0xFFFFFFFF);
B3995:
namespace\__storeI64($l7 + 10188, 0);
namespace\__storeI32($l7 + 10184, 1098293);
namespace\__storeI64($l7 + 10196, 0);
$l9 = 0;
namespace\__storeI32($l7 + 10204, 0);
$l63 = (namespace\__loadI64($l7 + 10256));
$l15 = (namespace\__loadI64($l7 + 10248));
$l10 = (namespace\__loadI32($l7 + 10240));
$l8 = 0;
$l12 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l4 = ($l10 + (namespace\__mul32((($l8 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l15 === $l8))) { goto B4018; }
F284::run(($l7 + 1752) & 0xFFFFFFFF, $l4);
$l11 = (namespace\__loadI64($l7 + 1768));
namespace\__storeI64($l7 + 10144, $l11);
namespace\__storeI64($l7 + 10136, (namespace\__loadI64($l7 + 1760)));
namespace\__storeI64($l7 + 10128, (namespace\__loadI64($l7 + 1752)));
$l2 = (namespace\f63(1221200, ($l7 + 10128) & 0xFFFFFFFF));
if ((($l11 < 1))) { goto B4033; }
namespace\f64(($l7 + 10128) & 0xFFFFFFFF);
B4033:
if ((($l2 < 7))) { goto B4017; }
$l11 = (namespace\__loadI64($l7 + 10200));
$t1065 = namespace\__loadI64($l7 + 10192);
if (((((($l11 < -6917529027641081856)) ? (((($l11 >> 56) & 255)) & 31) : $t1065) !== 0))) { goto B4040; }
$l16 = (namespace\__loadI64($l4 + 16));
namespace\__storeI64($l7 + 9528, $l16);
namespace\__storeI64($l7 + 9520, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l7 + 9512, (namespace\__loadI64($l4)));
if ((($l16 > 0))) { goto B4054; }
if ((($l16 !== -5764607523034234880))) { goto B4053; }
B4054:
namespace\f115(($l7 + 9512) & 0xFFFFFFFF);
$l11 = (namespace\__loadI64($l7 + 10200));
B4053:
if ((($l11 < 1))) { goto B4064; }
namespace\f64(($l7 + 10184) & 0xFFFFFFFF);
B4064:
namespace\__storeI64($l7 + 10200, (namespace\__loadI64($l7 + 9528)));
namespace\__storeI64($l7 + 10192, (namespace\__loadI64($l7 + 9520)));
namespace\__storeI64($l7 + 10184, (namespace\__loadI64($l7 + 9512)));
B4040:
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
B4018:
namespace\f315($l10, $l15, $l63);
$l8 = (namespace\__loadI64($l7 + 10200));
$t1078 = namespace\__loadI64($l7 + 10192);
if (((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t1078) === 0))) { goto B4082; }
namespace\f65(($l7 + 1728) & 0xFFFFFFFF, ($l7 + 10184) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l7 + 1744));
$l11 = (namespace\__loadI64($l7 + 1736));
$l4 = (namespace\__loadI32($l7 + 1732));
$l2 = (namespace\__loadI32($l7 + 1728));
if ((((namespace\__loadI64($l7 + 10200)) < 1))) { goto B4097; }
namespace\f64(($l7 + 10184) & 0xFFFFFFFF);
B4097:
namespace\__storeI64($l7 + 10088, $l8);
namespace\__storeI64($l7 + 10080, $l11);
namespace\__storeI32($l7 + 10076, $l4);
namespace\__storeI32($l7 + 10072, $l2);
F284::run(($l7 + 1704) & 0xFFFFFFFF, ($l7 + 10072) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l7 + 1720));
namespace\__storeI64($l7 + 10032, $l8);
namespace\__storeI64($l7 + 10024, (namespace\__loadI64($l7 + 1712)));
namespace\__storeI64($l7 + 10016, (namespace\__loadI64($l7 + 1704)));
if (((namespace\f923(($l7 + 10016) & 0xFFFFFFFF, 1245272)) & 1)) { goto B4115; }
if ((($l8 < 1))) { goto B4119; }
namespace\f64(($l7 + 10016) & 0xFFFFFFFF);
B4119:
$l1 = 0;
if ((((namespace\__loadI64($l7 + 10088)) < 1))) { goto B3963; }
namespace\f64(($l7 + 10072) & 0xFFFFFFFF);
goto B3963;
B4115:
F1118::run(($l7 + 1688) & 0xFFFFFFFF, ($l7 + 10016) & 0xFFFFFFFF, 1235928);
if ((((namespace\__loadI64($l7 + 1688)) !== 0))) { goto B4146; }
$l8 = (namespace\__loadI64($l7 + 1696));
namespace\f67(($l7 + 1664) & 0xFFFFFFFF, ($l7 + 10016) & 0xFFFFFFFF, 0, $l8);
$l11 = (namespace\__loadI64($l7 + 1680));
namespace\__storeI64($l7 + 9976, $l11);
namespace\__storeI64($l7 + 9968, (namespace\__loadI64($l7 + 1672)));
namespace\__storeI64($l7 + 9960, (namespace\__loadI64($l7 + 1664)));
if ((((namespace\__loadI64($l7 + 10032)) < 1))) { goto B4160; }
namespace\f64(($l7 + 10016) & 0xFFFFFFFF);
B4160:
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
if ((($l8 === 0))) { goto B4140; }
$l15 = (namespace\__loadI64($l7 + 10088));
$t1104 = namespace\__loadI64($l7 + 10080);
$l15 = (($l15 < -6917529027641081856)) ? (((($l15 >> 56) & 255)) & 31) : $t1104;
$l16 = (\is_int($v64 = $l15 + -1) ? $v64 : namespace\__add64($l15, -1));
if (((($l15 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B4141; }
namespace\f67(($l7 + 1640) & 0xFFFFFFFF, ($l7 + 10072) & 0xFFFFFFFF, $l8, $l16);
namespace\__storeI64($l7 + 9640, (namespace\__loadI64($l7 + 1656)));
namespace\__storeI64($l7 + 9632, (namespace\__loadI64($l7 + 1648)));
namespace\__storeI64($l7 + 9624, (namespace\__loadI64($l7 + 1640)));
if ((((namespace\__loadI64($l7 + 10088)) < 1))) { goto B4183; }
namespace\f64(($l7 + 10072) & 0xFFFFFFFF);
B4183:
namespace\f65(($l7 + 1616) & 0xFFFFFFFF, ($l7 + 9624) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l7 + 1632));
$l15 = (namespace\__loadI64($l7 + 1624));
$l4 = (namespace\__loadI32($l7 + 1620));
$l2 = (namespace\__loadI32($l7 + 1616));
if ((((namespace\__loadI64($l7 + 9640)) < 1))) { goto B4198; }
namespace\f64(($l7 + 9624) & 0xFFFFFFFF);
B4198:
namespace\__storeI64($l7 + 9920, $l8);
namespace\__storeI64($l7 + 9912, $l15);
namespace\__storeI32($l7 + 9908, $l4);
namespace\__storeI32($l7 + 9904, $l2);
$l4 = (namespace\f63(1221272, ($l7 + 9960) & 0xFFFFFFFF));
if ((($l11 < 1))) { goto B4210; }
namespace\f64(($l7 + 9960) & 0xFFFFFFFF);
B4210:
$t1119 = $l4;
if ($t1119 === 0) { goto B4145; } elseif ($t1119 === 1) { goto B4144; } elseif ($t1119 === 2) { goto B4143; } elseif ($t1119 === 3) { goto B4142; } elseif ($t1119 === 4) { goto B4138; } else { goto B4139; }
B4146:
if ((((namespace\__loadI64($l7 + 10032)) < 1))) { goto B4218; }
namespace\f64(($l7 + 10016) & 0xFFFFFFFF);
B4218:
$l1 = 0;
if ((((namespace\__loadI64($l7 + 10088)) < 1))) { goto B3963; }
namespace\f64(($l7 + 10072) & 0xFFFFFFFF);
goto B3963;
B4145:
F284::run(($l7 + 1448) & 0xFFFFFFFF, ($l7 + 9904) & 0xFFFFFFFF);
$l11 = (namespace\__loadI64($l7 + 1464));
namespace\__storeI64($l7 + 8912, $l11);
namespace\__storeI64($l7 + 8904, (namespace\__loadI64($l7 + 1456)));
namespace\__storeI64($l7 + 8896, (namespace\__loadI64($l7 + 1448)));
F1118::run(($l7 + 1432) & 0xFFFFFFFF, ($l7 + 8896) & 0xFFFFFFFF, 1221320);
if ((((namespace\__loadI64($l7 + 1432)) === 0))) { goto B4133; }
if ((($l11 < 1))) { goto B4243; }
namespace\f64(($l7 + 8896) & 0xFFFFFFFF);
B4243:
$l8 = (namespace\__loadI64($l7 + 9920));
$t1131 = namespace\__loadI64($l7 + 9912);
$l8 = (($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t1131;
goto B4132;
B4144:
F1120::run(($l7 + 8456) & 0xFFFFFFFF, ($l7 + 9904) & 0xFFFFFFFF, $l6);
if ((((namespace\__loadI64($l7 + 9920)) < 1))) { goto B4255; }
namespace\f64(($l7 + 9904) & 0xFFFFFFFF);
B4255:
namespace\__storeI64($l7 + 8912, (namespace\__loadI64($l7 + 8472)));
namespace\__storeI64($l7 + 8904, (namespace\__loadI64($l7 + 8464)));
namespace\__storeI64($l7 + 8896, (namespace\__loadI64($l7 + 8456)));
F1121::run(($l7 + 5304) & 0xFFFFFFFF, ($l7 + 8896) & 0xFFFFFFFF, $l6);
if ((((namespace\__loadI64($l7 + 8912)) < 1))) { goto B4268; }
namespace\f64(($l7 + 8896) & 0xFFFFFFFF);
B4268:
if (((namespace\__loadI328U($l7 + 5304)))) { goto B4275; }
$l12 = 1;
goto B4274;
B4275:
namespace\__storeI64($l7 + 10504, (namespace\__loadI64($l7 + 5313)));
namespace\__storeI64($l7 + 10511, (namespace\__loadI64($l7 + 5320)));
namespace\__storeI32($l7 + 10496, (namespace\__loadI32($l7 + 5338)));
namespace\__storeI3216($l7 + 10500, (namespace\__loadI3216U($l7 + 5342)));
$l2 = (namespace\__loadI328U($l7 + 5337));
$l10 = (namespace\__loadI328U($l7 + 5336));
$l8 = (namespace\__loadI64($l7 + 5328));
$l12 = (namespace\__loadI328U($l7 + 5312));
B4274:
namespace\__storeI64($l7 + 10480, (namespace\__loadI64($l7 + 8481)));
namespace\__storeI64($l7 + 10487, (namespace\__loadI64($l7 + 8488)));
namespace\__storeI32($l7 + 10472, (namespace\__loadI32($l7 + 8506)));
namespace\__storeI3216($l7 + 10476, (namespace\__loadI3216U($l7 + 8510)));
$l1 = 3;
$l11 = (namespace\__loadI64($l7 + 8520));
$l15 = (namespace\__loadI64($l7 + 8512));
$l6 = (namespace\__loadI328U($l7 + 8505));
$l3 = (namespace\__loadI328U($l7 + 8504));
$l16 = (namespace\__loadI64($l7 + 8496));
$l4 = (namespace\__loadI328U($l7 + 8480));
$l13 = $l9;
goto B3962;
B4143:
F1120::run(($l7 + 9136) & 0xFFFFFFFF, ($l7 + 9904) & 0xFFFFFFFF, $l6);
if ((((namespace\__loadI64($l7 + 9920)) < 1))) { goto B4324; }
namespace\f64(($l7 + 9904) & 0xFFFFFFFF);
B4324:
namespace\__storeI64($l7 + 8912, (namespace\__loadI64($l7 + 9152)));
namespace\__storeI64($l7 + 8904, (namespace\__loadI64($l7 + 9144)));
namespace\__storeI64($l7 + 8896, (namespace\__loadI64($l7 + 9136)));
namespace\f968(($l7 + 9848) & 0xFFFFFFFF, ($l7 + 8896) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l7 + 8912)) < 1))) { goto B4337; }
namespace\f64(($l7 + 8896) & 0xFFFFFFFF);
B4337:
$l1 = ($l7 + 9184) & 0xFFFFFFFF;
$l4 = 1;
$l15 = (namespace\__loadI64($l7 + 9864));
$l3 = (namespace\__loadI32($l7 + 9848));
$l11 = (namespace\__loadI64($l7 + 9856));
$l14 = (int)(($l11 === 0));
if ((($l14 === 0))) { goto B4349; }
$l12 = 1;
goto B4135;
B4349:
F1121::run(($l7 + 5304) & 0xFFFFFFFF, $l3, $l6);
if (((namespace\__loadI328U($l7 + 5304)))) { goto B4360; }
$l12 = 1;
goto B4359;
B4360:
namespace\__storeI64($l7 + 10504, (namespace\__loadI64($l7 + 5313)));
namespace\__storeI64($l7 + 10511, (namespace\__loadI64($l7 + 5320)));
namespace\__storeI32($l7 + 10496, (namespace\__loadI32($l7 + 5338)));
namespace\__storeI3216($l7 + 10500, (namespace\__loadI3216U($l7 + 5342)));
$l2 = (namespace\__loadI328U($l7 + 5337));
$l10 = (namespace\__loadI328U($l7 + 5336));
$l8 = (namespace\__loadI64($l7 + 5328));
$l12 = (namespace\__loadI328U($l7 + 5312));
B4359:
if ((($l11 === 1))) { goto B4135; }
F1121::run(($l7 + 5304) & 0xFFFFFFFF, ($l3 + 24) & 0xFFFFFFFF, $l6);
namespace\f315($l3, $l11, $l15);
if (((namespace\__loadI328U($l7 + 5304)))) { goto B4388; }
$l4 = 1;
goto B4134;
B4388:
namespace\__storeI64($l7 + 10480, (namespace\__loadI64($l7 + 5313)));
namespace\__storeI64($l7 + 10487, (namespace\__loadI64($l7 + 5320)));
namespace\__storeI32($l7 + 10472, (namespace\__loadI32($l7 + 5338)));
namespace\__storeI3216($l7 + 10476, (namespace\__loadI3216U($l7 + 5342)));
$l4 = (namespace\__loadI328U($l7 + 5312));
$l16 = (namespace\__loadI64($l7 + 5328));
$l3 = (namespace\__loadI328U($l7 + 5336));
$l6 = (namespace\__loadI328U($l7 + 5337));
goto B4134;
B4142:
F1062::run(($l7 + 9848) & 0xFFFFFFFF, ($l7 + 9904) & 0xFFFFFFFF, 44);
if ((((namespace\__loadI64($l7 + 9920)) < 1))) { goto B4414; }
namespace\f64(($l7 + 9904) & 0xFFFFFFFF);
B4414:
$l3 = (namespace\__loadI32($l7 + 9848));
$l16 = (namespace\__loadI64($l7 + 9856));
if (((((int)(($l16 === 0))) === 0))) { goto B4423; }
$l10 = 0;
$l11 = 0;
goto B4422;
B4423:
namespace\f65(($l7 + 1496) & 0xFFFFFFFF, $l3);
$l11 = (namespace\__loadI64($l7 + 1512));
namespace\__storeI64($l7 + 9584, $l11);
namespace\__storeI64($l7 + 9576, (namespace\__loadI64($l7 + 1504)));
namespace\__storeI64($l7 + 9568, (namespace\__loadI64($l7 + 1496)));
F284::run(($l7 + 1472) & 0xFFFFFFFF, ($l7 + 9568) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l7 + 1488));
$l15 = (namespace\__loadI64($l7 + 1480));
$l2 = (namespace\__loadI32($l7 + 1476));
$l4 = (namespace\__loadI32($l7 + 1472));
if ((($l11 < 1))) { goto B4449; }
namespace\f64(($l7 + 9568) & 0xFFFFFFFF);
B4449:
namespace\__storeI32($l7 + 9796, $l2);
namespace\__storeI32($l7 + 9792, $l4);
namespace\__storeI64($l7 + 9808, $l8);
namespace\__storeI64($l7 + 9800, $l15);
$l11 = 0;
$l2 = (int)(($l8 < -6917529027641081856));
if ((((($l2) ? (((($l8 >> 56) & 255)) & 31) : $l15) !== 7))) { goto B4461; }
$l4 = ($l2) ? (($l7 + 9792) & 0xFFFFFFFF) : $l4;
if ((((namespace\f21($l4, 1060585, 7)) === 0))) { goto B4460; }
$l11 = ((int)(((namespace\f21($l4, 1054639, 7)) === 0)));
B4461:
$l10 = 0;
if ((($l8 >= 1))) { goto B4459; }
goto B4422;
B4460:
$l11 = 1;
$l10 = 1;
if ((($l8 < 1))) { goto B4422; }
B4459:
namespace\f64(($l7 + 9792) & 0xFFFFFFFF);
B4422:
namespace\__zero24($l7 + 9736);
$l8 = (\is_int($v64 = $l16 - $l11) ? $v64 : namespace\__sub64($l16, $l11));
$l8 = ((($l16 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN))) ? 0 : $l8;
$l4 = ($l3 + (namespace\__mul32((($l11 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l12 = ($l7 + 8904) & 0xFFFFFFFF;
$l1 = ((($l7 + 5304) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B4497; }
namespace\f968(($l7 + 9456) & 0xFFFFFFFF, $l4);
$l11 = (namespace\__loadI64($l7 + 9472));
$l2 = (namespace\__loadI32($l7 + 9456));
$l15 = (namespace\__loadI64($l7 + 9464));
if ((!((1 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B4496; }
$l20 = (namespace\__loadF64($l6));
$l19 = (namespace\__loadF64($l6 + 8));
$l21 = (namespace\__loadF64($l6 + 16));
$l74 = (namespace\__loadF64($l6 + 24));
F1122::run(($l7 + 8896) & 0xFFFFFFFF, $l2, $l20, $l19, $l21, $l74);
if ((((namespace\__loadI328U($l7 + 8896)) !== 1))) { goto B4496; }
namespace\__storeI64($l7 + 9696, (namespace\__loadI64($l12 + 16)));
namespace\__storeI64($l7 + 9688, (namespace\__loadI64($l12 + 8)));
namespace\__storeI64($l7 + 9680, (namespace\__loadI64($l12)));
F1122::run(($l7 + 8896) & 0xFFFFFFFF, ($l2 + 24) & 0xFFFFFFFF, $l20, $l19, $l21, $l74);
namespace\f315($l2, $l15, $l11);
if ((((namespace\__loadI328U($l7 + 8896)) !== 1))) { goto B4494; }
namespace\__storeI64($l1 + 16, (namespace\__loadI64($l12 + 16)));
namespace\__storeI64($l1 + 8, (namespace\__loadI64($l12 + 8)));
namespace\__storeI64($l1, (namespace\__loadI64($l12)));
namespace\__storeI64($l7 + 5304, (namespace\__loadI64($l7 + 9680)));
namespace\__storeI64($l7 + 5312, (namespace\__loadI64($l7 + 9688)));
namespace\__storeI64($l7 + 5320, (namespace\__loadI64($l7 + 9696)));
$t1232 = namespace\f69(($l7 + 9736) & 0xFFFFFFFF, 48, 3310737105);
namespace\__copy($__bloodpdfEngineM, $t1232, ($l7 + 5304) & 0xFFFFFFFF, 48);
goto B4494;
B4497:
$t1233 = namespace\__loadI64($l7 + 9864);
namespace\f315($l3, $l16, $t1233);
$t1234 = namespace\__loadI64($l7 + 9744);
if ((((2 ^ \PHP_INT_MIN) < ($t1234 ^ \PHP_INT_MIN)))) { goto B4495; }
$l1 = 0;
if ((((namespace\__loadI64($l7 + 9752)) === 0))) { goto B3963; }
namespace\f80((namespace\__loadI6432U($l7 + 9736)));
goto B3963;
B4496:
namespace\f315($l2, $l15, $l11);
goto B4494;
B4495:
namespace\__storeI64($l7 + 10504, (namespace\__loadI64($l7 + 9737)));
namespace\__storeI64($l7 + 10511, (namespace\__loadI64($l7 + 9744)));
$l1 = 5;
$l8 = (namespace\__loadI64($l7 + 9752));
$l12 = (namespace\__loadI328U($l7 + 9736));
goto B4137;
B4494:
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
B4141:
namespace\f45(1655368552, 96);
namespace\__trap();
B4140:
namespace\f45(1655368552, 93);
namespace\__trap();
B4139:
$l1 = 0;
if ((((namespace\__loadI64($l7 + 9920)) < 1))) { goto B3963; }
namespace\f64(($l7 + 9904) & 0xFFFFFFFF);
goto B3963;
B4138:
F1062::run(($l7 + 8896) & 0xFFFFFFFF, ($l7 + 9904) & 0xFFFFFFFF, 44);
if ((((namespace\__loadI64($l7 + 9920)) < 1))) { goto B4594; }
namespace\f64(($l7 + 9904) & 0xFFFFFFFF);
B4594:
namespace\__storeI64($l7 + 9852, 0);
namespace\__storeI32($l7 + 9848, 1098293);
namespace\__storeI64($l7 + 9860, 0);
namespace\__storeI32($l7 + 9868, 0);
$l11 = (namespace\__loadI64($l7 + 8904));
if (((($l11 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B4605; }
$l4 = (namespace\__loadI32($l7 + 8896));
namespace\f65(($l7 + 1568) & 0xFFFFFFFF, $l4);
$l15 = (namespace\__loadI64($l7 + 1584));
namespace\__storeI64($l7 + 9808, $l15);
namespace\__storeI64($l7 + 9800, (namespace\__loadI64($l7 + 1576)));
namespace\__storeI64($l7 + 9792, (namespace\__loadI64($l7 + 1568)));
F284::run(($l7 + 1544) & 0xFFFFFFFF, ($l7 + 9792) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l7 + 1560));
namespace\__storeI64($l7 + 9752, $l8);
$l16 = (namespace\__loadI64($l7 + 1552));
namespace\__storeI64($l7 + 9744, $l16);
namespace\__storeI32($l7 + 9740, (namespace\__loadI32($l7 + 1548)));
$l2 = (namespace\__loadI32($l7 + 1544));
namespace\__storeI32($l7 + 9736, $l2);
if ((($l15 < 1))) { goto B4632; }
namespace\f64(($l7 + 9792) & 0xFFFFFFFF);
B4632:
$l10 = 0;
$l12 = (int)(($l8 < -6917529027641081856));
if ((((($l12) ? (((($l8 >> 56) & 255)) & 31) : $l16) !== 7))) { goto B4638; }
$l10 = (int)(((namespace\f21(($l12) ? (($l7 + 9736) & 0xFFFFFFFF) : $l2, 1060585, 7)) === 0));
B4638:
if ((($l8 < 1))) { goto B4645; }
namespace\f64(($l7 + 9736) & 0xFFFFFFFF);
B4645:
namespace\f65(($l7 + 1520) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF);
$l15 = (namespace\__loadI64($l7 + 1520));
$l16 = (namespace\__loadI64($l7 + 1528));
$l8 = (namespace\__loadI64($l7 + 1536));
$t1264 = namespace\__loadI64($l7 + 8912);
namespace\f315($l4, $l11, $t1264);
namespace\__storeI64($l7 + 9864, $l8);
namespace\__storeI64($l7 + 9856, $l16);
namespace\__storeI64($l7 + 9848, $l15);
goto B4604;
B4605:
$l4 = (namespace\__loadI32($l7 + 8896));
if ((($l11 === 1))) { goto B4667; }
$l8 = 0;
$t1267 = namespace\__loadI64($l7 + 8912);
namespace\f315($l4, 0, $t1267);
goto B4666;
B4667:
namespace\f65(($l7 + 1592) & 0xFFFFFFFF, $l4);
$l11 = (namespace\__loadI64($l7 + 1592));
$l15 = (namespace\__loadI64($l7 + 1600));
$l8 = (namespace\__loadI64($l7 + 1608));
$t1271 = namespace\__loadI64($l7 + 8912);
namespace\f315($l4, 1, $t1271);
namespace\__storeI64($l7 + 9864, $l8);
namespace\__storeI64($l7 + 9856, $l15);
namespace\__storeI64($l7 + 9848, $l11);
B4666:
$l10 = 0;
B4604:
F1107::run(($l7 + 5304) & 0xFFFFFFFF, ($l7 + 9848) & 0xFFFFFFFF);
if ((($l8 < 1))) { goto B4691; }
namespace\f64(($l7 + 9848) & 0xFFFFFFFF);
B4691:
$l1 = 0;
if ((((namespace\__loadI328U($l7 + 5304)) === 0))) { goto B3963; }
$l8 = (namespace\__loadI64($l7 + 5328));
$t1276 = namespace\__loadI64($l7 + 5320);
if (((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t1276) === 0))) { goto B4136; }
namespace\__storeI64($l7 + 10504, (namespace\__loadI64($l7 + 5313)));
namespace\__storeI64($l7 + 10511, (namespace\__loadI64($l7 + 5320)));
$l1 = 6;
$l12 = (namespace\__loadI328U($l7 + 5312));
B4137:
$l2 = $l9;
goto B3962;
B4136:
if ((($l8 < 1))) { goto B3963; }
namespace\f64(($l7 + 5312) & 0xFFFFFFFF);
goto B3963;
B4135:
namespace\f315($l3, $l11, $l15);
if ((($l14 === 0))) { goto B4722; }
goto B4134;
B4722:
namespace\__storeI64($l7 + 10487, (namespace\__loadI64($l7 + 10511)));
namespace\__storeI64($l7 + 10480, (namespace\__loadI64($l7 + 10504)));
namespace\__storeI32($l7 + 10472, (namespace\__loadI32($l7 + 10496)));
namespace\__storeI3216($l7 + 10476, (namespace\__loadI3216U($l7 + 10500)));
$l3 = $l10;
$l6 = $l2;
$l16 = $l8;
$l4 = $l12;
B4134:
namespace\__storeI32($l7 + 5304, (namespace\__loadI32($l7 + 9177)));
namespace\__storeI32($l7 + 5307, (namespace\__loadI32($l7 + 9180)));
namespace\__storeI64($l7 + 5311, (namespace\__loadI64($l1)));
namespace\__storeI64($l7 + 5319, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l7 + 5327, (namespace\__loadI64($l1 + 16)));
$l1 = 4;
$l13 = (namespace\__loadI328U($l7 + 9176));
$l11 = (namespace\__loadI64($l7 + 9168));
$l15 = (namespace\__loadI64($l7 + 9160));
goto B3962;
B4133:
$l8 = (namespace\__loadI64($l7 + 1440));
if ((($l11 < 1))) { goto B4132; }
namespace\f64(($l7 + 8896) & 0xFFFFFFFF);
B4132:
namespace\f67(($l7 + 1408) & 0xFFFFFFFF, ($l7 + 9904) & 0xFFFFFFFF, 0, $l8);
$l11 = (namespace\__loadI64($l7 + 1424));
namespace\__storeI64($l7 + 9808, $l11);
namespace\__storeI64($l7 + 9800, (namespace\__loadI64($l7 + 1416)));
namespace\__storeI64($l7 + 9792, (namespace\__loadI64($l7 + 1408)));
namespace\f65(($l7 + 1384) & 0xFFFFFFFF, ($l7 + 9792) & 0xFFFFFFFF);
$l15 = (namespace\__loadI64($l7 + 1400));
namespace\__storeI64($l7 + 9864, $l15);
namespace\__storeI64($l7 + 9856, (namespace\__loadI64($l7 + 1392)));
namespace\__storeI64($l7 + 9848, (namespace\__loadI64($l7 + 1384)));
if ((($l11 < 1))) { goto B4781; }
namespace\f64(($l7 + 9792) & 0xFFFFFFFF);
B4781:
$l11 = (namespace\__loadI64($l7 + 9920));
$t1305 = namespace\__loadI64($l7 + 9912);
$l16 = (($l11 < -6917529027641081856)) ? (((($l11 >> 56) & 255)) & 31) : $t1305;
if ((!(($l8 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B4789; }
namespace\f67(($l7 + 1360) & 0xFFFFFFFF, ($l7 + 9904) & 0xFFFFFFFF, (\is_int($v64 = $l8 + 7) ? $v64 : namespace\__add64($l8, 7)), $l16);
$l8 = (namespace\__loadI64($l7 + 1376));
namespace\__storeI64($l7 + 9752, $l8);
namespace\__storeI64($l7 + 9744, (namespace\__loadI64($l7 + 1368)));
namespace\__storeI64($l7 + 9736, (namespace\__loadI64($l7 + 1360)));
if ((((namespace\__loadI64($l7 + 9920)) < 1))) { goto B4804; }
namespace\f64(($l7 + 9904) & 0xFFFFFFFF);
B4804:
namespace\f65(($l7 + 1336) & 0xFFFFFFFF, ($l7 + 9736) & 0xFFFFFFFF);
$l11 = (namespace\__loadI64($l7 + 1352));
namespace\__storeI64($l7 + 9696, $l11);
namespace\__storeI64($l7 + 9688, (namespace\__loadI64($l7 + 1344)));
namespace\__storeI64($l7 + 9680, (namespace\__loadI64($l7 + 1336)));
if ((($l8 < 1))) { goto B4818; }
namespace\f64(($l7 + 9736) & 0xFFFFFFFF);
B4818:
F1123::run(($l7 + 5304) & 0xFFFFFFFF, ($l7 + 9680) & 0xFFFFFFFF, $l6);
if ((($l11 < 1))) { goto B4824; }
namespace\f64(($l7 + 9680) & 0xFFFFFFFF);
B4824:
if (((namespace\__loadI328U($l7 + 5304)))) { goto B4787; }
namespace\__storeI64($l7 + 9576, 0);
namespace\__storeI64($l7 + 9568, 0);
namespace\__storeI64($l7 + 10448, 0);
namespace\__storeI64($l7 + 10455, 0);
namespace\__storeI64($l7 + 9456, 0);
namespace\__storeI64($l7 + 9464, 0);
goto B4788;
B4789:
if ((($l11 < 1))) { goto B4840; }
namespace\f64(($l7 + 9904) & 0xFFFFFFFF);
B4840:
namespace\__storeI64($l7 + 9576, 0);
namespace\__storeI64($l7 + 9568, 0);
namespace\__storeI64($l7 + 10448, 0);
namespace\__storeI64($l7 + 10455, 0);
namespace\__storeI64($l7 + 9456, 0);
namespace\__storeI64($l7 + 9464, 0);
B4788:
$l22 = -1.0;
$l17 = 0;
$l75 = -1.0;
$l76 = -1.0;
$l77 = -1.0;
goto B4786;
B4787:
namespace\__storeI64($l7 + 9576, (namespace\__loadI64($l7 + 5320)));
namespace\__storeI64($l7 + 9568, (namespace\__loadI64($l7 + 5312)));
namespace\__storeI64($l7 + 10448, (namespace\__loadI64($l7 + 5329)));
namespace\__storeI64($l7 + 10455, (namespace\__loadI64($l7 + 5336)));
namespace\__storeI64($l7 + 9456, (namespace\__loadI64($l7 + 5360)));
namespace\__storeI64($l7 + 9464, (namespace\__loadI64($l7 + 5368)));
$l77 = (namespace\__loadF32($l7 + 5356));
$l76 = (namespace\__loadF32($l7 + 5352));
$l75 = (namespace\__loadF32($l7 + 5348));
$l22 = (namespace\__loadF32($l7 + 5344));
$l17 = (namespace\__loadI328U($l7 + 5328));
B4786:
F1093::run(($l7 + 5304) & 0xFFFFFFFF, ($l7 + 9848) & 0xFFFFFFFF, $l6);
if ((($l15 < 1))) { goto B4883; }
namespace\f64(($l7 + 9848) & 0xFFFFFFFF);
B4883:
namespace\__storeI64($l7 + 10424, (namespace\__loadI64($l7 + 5313)));
namespace\__storeI64($l7 + 10431, (namespace\__loadI64($l7 + 5320)));
namespace\__storeI32($l7 + 10296, (namespace\__loadI32($l7 + 5338)));
namespace\__storeI3216($l7 + 10300, (namespace\__loadI3216U($l7 + 5342)));
namespace\__storeI64($l7 + 10400, (namespace\__loadI64($l7 + 5345)));
namespace\__storeI64($l7 + 10407, (namespace\__loadI64($l7 + 5352)));
$l12 = (namespace\__loadI328U($l7 + 5312));
$l8 = (namespace\__loadI64($l7 + 5328));
$l10 = (namespace\__loadI328U($l7 + 5336));
$l2 = (namespace\__loadI328U($l7 + 5337));
$l4 = (namespace\__loadI328U($l7 + 5344));
$l1 = (namespace\__loadI328U($l7 + 5304));
namespace\__storeI32($l7 + 9432, (namespace\__loadI32($l7 + 5370)));
namespace\__storeI3216($l7 + 9436, (namespace\__loadI3216U($l7 + 5374)));
namespace\__storeI64($l7 + 10376, (namespace\__loadI64($l7 + 5393)));
namespace\__storeI64($l7 + 10383, (namespace\__loadI64($l7 + 5400)));
if ((($l1 === 1))) { goto B4920; }
$l1 = 0;
goto B3963;
B4920:
$l6 = (namespace\__loadI328U($l7 + 5369));
$l3 = (namespace\__loadI328U($l7 + 5368));
$l16 = (namespace\__loadI64($l7 + 5360));
$l15 = (namespace\__loadI64($l7 + 5376));
$l11 = (namespace\__loadI64($l7 + 5384));
$l13 = (namespace\__loadI328U($l7 + 5392));
namespace\__storeI64($l7 + 10511, (namespace\__loadI64($l7 + 10431)));
namespace\__storeI64($l7 + 10504, (namespace\__loadI64($l7 + 10424)));
namespace\__storeI32($l7 + 10496, (namespace\__loadI32($l7 + 10296)));
namespace\__storeI3216($l7 + 10500, (namespace\__loadI3216U($l7 + 10300)));
namespace\__storeI64($l7 + 10480, (namespace\__loadI64($l7 + 10400)));
namespace\__storeI64($l7 + 10487, (namespace\__loadI64($l7 + 10407)));
namespace\__storeI32($l7 + 10472, (namespace\__loadI32($l7 + 9432)));
namespace\__storeI3216($l7 + 10476, (namespace\__loadI3216U($l7 + 9436)));
namespace\__storeI64($l7 + 5311, (namespace\__loadI64($l7 + 10383)));
namespace\__storeI64($l7 + 5304, (namespace\__loadI64($l7 + 10376)));
namespace\__storeI64($l7 + 5327, (namespace\__loadI64($l7 + 9576)));
namespace\__storeI64($l7 + 5319, (namespace\__loadI64($l7 + 9568)));
namespace\__storeI64($l7 + 10359, (namespace\__loadI64($l7 + 10455)));
namespace\__storeI64($l7 + 10352, (namespace\__loadI64($l7 + 10448)));
namespace\__storeI64($l7 + 10328, (namespace\__loadI64($l7 + 9464)));
namespace\__storeI64($l7 + 10320, (namespace\__loadI64($l7 + 9456)));
$l1 = 2;
$l14 = $l9;
$l9 = $l17;
goto B3962;
B4082:
if ((($l8 < 1))) { goto B4975; }
namespace\f64(($l7 + 10184) & 0xFFFFFFFF);
B4975:
$l1 = $l12 & 1;
$l12 = $l9;
goto B3962;
B4017:
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l9 = ((namespace\__shru64(50462976, ((($l2 << (3 & 31)) & 0xFFFFFFFF)))) & 0xFFFFFFFF);
$l12 = 1;
continue 1;
}
B3963:
B3962:
if (((((((namespace\__loadI328U($l0)) + 4294967291) & 0xFFFFFFFF) & 255) < 2))) { goto B1070; }
goto B1069;
B1204:
F1104::run(($l7 + 5304) & 0xFFFFFFFF, $l3, $l6, 50.0);
namespace\__storeI64($l7 + 8472, (namespace\__loadI64($l7 + 5320)));
namespace\__storeI64($l7 + 8464, (namespace\__loadI64($l7 + 5312)));
namespace\__storeI64($l7 + 8456, (namespace\__loadI64($l7 + 5304)));
namespace\__storeI64($l7 + 8480, (namespace\__loadI64($l7 + 5328)));
namespace\__storeI64($l7 + 8488, (namespace\__loadI64($l7 + 5336)));
namespace\__storeI64($l7 + 8496, (namespace\__loadI64($l7 + 5344)));
namespace\__copy($__bloodpdfEngineM, ($l0 + 1136) & 0xFFFFFFFF, ($l7 + 8456) & 0xFFFFFFFF, 48);
$l9 = 1;
goto B99;
B1203:
$l9 = 0;
$l4 = (namespace\f63(1219720, $l4));
if (((($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) < namespace\__s32(0)))) { goto B99; }
namespace\__storeI328($l0 + 3113, (($l4 < 4)) ? $l4 : 4);
$l9 = 1;
goto B99;
B1202:
F1117::run(($l7 + 1152) & 0xFFFFFFFF, $l3, $l6);
if ((((namespace\__loadI64($l7 + 1152)) !== 1))) { goto B99; }
namespace\__storeI64($l0 + 2944, (namespace\__loadI64($l7 + 1160)));
$l9 = 1;
goto B99;
B1201:
$t1386 = (namespace\f63(1219984, $l4));
if ($t1386 === 0) { goto B1058; } elseif ($t1386 === 1) { goto B1059; } elseif ($t1386 === 2) { goto B1060; } elseif ($t1386 === 3) { goto B1061; } elseif ($t1386 === 4) { goto B1062; } elseif ($t1386 === 5) { goto B1063; } else { goto B99; }
B1200:
$t1388 = (namespace\f63(1220752, $l4));
if ($t1388 === 0) { goto B1052; } elseif ($t1388 === 1) { goto B1053; } elseif ($t1388 === 2) { goto B1054; } elseif ($t1388 === 3) { goto B1055; } elseif ($t1388 === 4) { goto B1056; } elseif ($t1388 === 5) { goto B1057; } else { goto B99; }
B1199:
$l4 = (F1124::run($l4)) & 255;
if ((($l4 === 10))) { goto B99; }
namespace\__storeI328($l0 + 3114, $l4);
$l9 = 1;
goto B99;
B1198:
$l2 = (namespace\f325($l4, 1219864));
$l4 = (namespace\f325($l4, 1221696)) & 1;
namespace\__storeI328($l0 + 3117, ($l2 & 1) ? (($l4) ? 3 : 1) : (($l4) ? 2 : 0));
$l9 = 1;
goto B99;
B1197:
if (((((namespace\f325($l3, 1233720)) & 1) === 0))) { goto B5055; }
F1062::run(($l7 + 8456) & 0xFFFFFFFF, $l3, 47);
$l11 = 4;
$l8 = (namespace\__loadI64($l7 + 8464));
if ((!((4 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B5061; }
$t1397 = namespace\__loadI32($l7 + 8456);
$t1398 = namespace\__loadI64($l7 + 8472);
namespace\f315($t1397, $l8, $t1398);
goto B99;
B5061:
if (((((int)(($l8 === 0))) === 0))) { goto B5072; }
$l15 = 0;
$l4 = 0;
$l2 = 1054634;
$l9 = 0;
goto B5071;
B5072:
$t1400 = namespace\__loadI32($l7 + 8456);
namespace\f65(($l7 + 1064) & 0xFFFFFFFF, $t1400);
$l4 = (int)(($l8 !== 1));
$l15 = (namespace\__loadI64($l7 + 1080));
$l11 = (namespace\__loadI64($l7 + 1072));
$l9 = (namespace\__loadI32($l7 + 1068));
$l2 = (namespace\__loadI32($l7 + 1064));
B5071:
namespace\__storeI64($l7 + 9152, $l15);
namespace\__storeI64($l7 + 9144, $l11);
namespace\__storeI32($l7 + 9140, $l9);
namespace\__storeI32($l7 + 9136, $l2);
if ((($l4 === 0))) { goto B5098; }
$t1406 = namespace\__loadI32($l7 + 8456);
namespace\f65(($l7 + 1040) & 0xFFFFFFFF, ($t1406 + 24) & 0xFFFFFFFF);
namespace\__storeI64($l7 + 10088, (namespace\__loadI64($l7 + 1056)));
namespace\__storeI64($l7 + 10080, (namespace\__loadI64($l7 + 1048)));
namespace\__storeI64($l7 + 10072, (namespace\__loadI64($l7 + 1040)));
goto B5097;
B5098:
if (((((F1125::run(($l7 + 9136) & 0xFFFFFFFF)) & 1) === 0))) { goto B5111; }
$l11 = (namespace\__loadI64($l7 + 9152));
namespace\__storeI64($l7 + 10088, $l11);
namespace\__storeI64($l7 + 10080, (namespace\__loadI64($l7 + 9144)));
namespace\__storeI64($l7 + 10072, (namespace\__loadI64($l7 + 9136)));
if ((($l11 > 0))) { goto B5122; }
if ((($l11 !== -5764607523034234880))) { goto B5097; }
B5122:
namespace\f115(($l7 + 10072) & 0xFFFFFFFF);
goto B5097;
B5111:
namespace\__store24($l7 + 10072, 0, 4, 1054634);
B5097:
namespace\__storeI64($l7 + 8912, (namespace\__loadI64($l7 + 10088)));
namespace\__storeI64($l7 + 8904, (namespace\__loadI64($l7 + 10080)));
namespace\__storeI64($l7 + 8896, (namespace\__loadI64($l7 + 10072)));
if (((($l8 ^ \PHP_INT_MIN) < (3 ^ \PHP_INT_MIN)))) { goto B5143; }
$t1421 = namespace\__loadI32($l7 + 8456);
namespace\f65(($l7 + 1016) & 0xFFFFFFFF, ($t1421 + 48) & 0xFFFFFFFF);
namespace\__storeI64($l7 + 10032, (namespace\__loadI64($l7 + 1032)));
namespace\__storeI64($l7 + 10024, (namespace\__loadI64($l7 + 1024)));
namespace\__storeI64($l7 + 10016, (namespace\__loadI64($l7 + 1016)));
goto B5142;
B5143:
if (((((F1125::run(($l7 + 9136) & 0xFFFFFFFF)) & 1) === 0))) { goto B5156; }
$l11 = (namespace\__loadI64($l7 + 9152));
namespace\__storeI64($l7 + 10032, $l11);
namespace\__storeI64($l7 + 10024, (namespace\__loadI64($l7 + 9144)));
namespace\__storeI64($l7 + 10016, (namespace\__loadI64($l7 + 9136)));
if ((($l11 > 0))) { goto B5167; }
if ((($l11 !== -5764607523034234880))) { goto B5142; }
B5167:
namespace\f115(($l7 + 10016) & 0xFFFFFFFF);
goto B5142;
B5156:
namespace\__store24($l7 + 10016, 0, 4, 1054634);
B5142:
namespace\__storeI64($l7 + 9072, (namespace\__loadI64($l7 + 10032)));
namespace\__storeI64($l7 + 9064, (namespace\__loadI64($l7 + 10024)));
namespace\__storeI64($l7 + 9056, (namespace\__loadI64($l7 + 10016)));
$l4 = (namespace\__loadI32($l7 + 8456));
if ((($l8 !== 4))) { goto B5190; }
namespace\f65(($l7 + 992) & 0xFFFFFFFF, ($l4 + 72) & 0xFFFFFFFF);
namespace\__storeI64($l7 + 9976, (namespace\__loadI64($l7 + 1008)));
namespace\__storeI64($l7 + 9968, (namespace\__loadI64($l7 + 1000)));
namespace\__storeI64($l7 + 9960, (namespace\__loadI64($l7 + 992)));
$t1440 = namespace\__loadI64($l7 + 8472);
namespace\f315($l4, 4, $t1440);
goto B5189;
B5190:
$t1441 = namespace\__loadI64($l7 + 8472);
namespace\f315($l4, $l8, $t1441);
if (((((F1125::run(($l7 + 8896) & 0xFFFFFFFF)) & 1) === 0))) { goto B5206; }
$l8 = (namespace\__loadI64($l7 + 8912));
namespace\__storeI64($l7 + 9976, $l8);
namespace\__storeI64($l7 + 9968, (namespace\__loadI64($l7 + 8904)));
namespace\__storeI64($l7 + 9960, (namespace\__loadI64($l7 + 8896)));
if ((($l8 > 0))) { goto B5217; }
if ((($l8 !== -5764607523034234880))) { goto B5189; }
B5217:
namespace\f115(($l7 + 9960) & 0xFFFFFFFF);
goto B5189;
B5206:
namespace\__store24($l7 + 9960, 0, 4, 1054634);
B5189:
namespace\__storeI64($l7 + 9312, (namespace\__loadI64($l7 + 9976)));
namespace\__storeI64($l7 + 9304, (namespace\__loadI64($l7 + 9968)));
namespace\__storeI64($l7 + 9296, (namespace\__loadI64($l7 + 9960)));
namespace\__storeI64($l7 + 10244, 0);
namespace\__storeI32($l7 + 10240, 1098293);
namespace\__storeI64($l7 + 10252, 0);
namespace\__storeI32($l7 + 10260, 0);
namespace\f184(($l7 + 9136) & 0xFFFFFFFF, ($l7 + 10240) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l7 + 9152)) < 1))) { goto B5242; }
namespace\f64(($l7 + 9136) & 0xFFFFFFFF);
B5242:
namespace\f179(($l7 + 10240) & 0xFFFFFFFF, 1094842, 3, 4054531921);
namespace\f184(($l7 + 9056) & 0xFFFFFFFF, ($l7 + 10240) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l7 + 9072)) < 1))) { goto B5250; }
namespace\f64(($l7 + 9056) & 0xFFFFFFFF);
B5250:
F1126::run(($l7 + 5304) & 0xFFFFFFFF, ($l7 + 10240) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l7 + 10256)) < 1))) { goto B5257; }
namespace\f64(($l7 + 10240) & 0xFFFFFFFF);
B5257:
$l4 = ($l0 + 512) & 0xFFFFFFFF;
F1127::run($l4);
namespace\__copy($__bloodpdfEngineM, $l4, ($l7 + 5304) & 0xFFFFFFFF, 88);
namespace\__storeI64($l7 + 10188, 0);
namespace\__storeI32($l7 + 10184, 1098293);
namespace\__storeI64($l7 + 10196, 0);
namespace\__storeI32($l7 + 10204, 0);
namespace\f184(($l7 + 8896) & 0xFFFFFFFF, ($l7 + 10184) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l7 + 8912)) < 1))) { goto B5271; }
namespace\f64(($l7 + 8896) & 0xFFFFFFFF);
B5271:
namespace\f179(($l7 + 10184) & 0xFFFFFFFF, 1094842, 3, 4054531921);
namespace\f184(($l7 + 9296) & 0xFFFFFFFF, ($l7 + 10184) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l7 + 9312)) < 1))) { goto B5279; }
namespace\f64(($l7 + 9296) & 0xFFFFFFFF);
B5279:
F1126::run(($l7 + 5304) & 0xFFFFFFFF, ($l7 + 10184) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l7 + 10200)) < 1))) { goto B5286; }
namespace\f64(($l7 + 10184) & 0xFFFFFFFF);
B5286:
$l4 = ($l0 + 424) & 0xFFFFFFFF;
F1127::run($l4);
namespace\__copy($__bloodpdfEngineM, $l4, ($l7 + 5304) & 0xFFFFFFFF, 88);
if ((((namespace\__loadI64($l0 + 2232)) < 1))) { goto B5295; }
namespace\f64(($l0 + 2216) & 0xFFFFFFFF);
B5295:
namespace\__storeI64($l0 + 2220, 0);
namespace\__storeI32($l0 + 2216, 1098293);
namespace\__storeI64($l0 + 2228, 0);
namespace\__storeI32($l0 + 2236, 0);
goto B691;
B5055:
namespace\f65(($l7 + 1112) & 0xFFFFFFFF, $l3);
namespace\__storeI64($l7 + 10144, (namespace\__loadI64($l7 + 1128)));
namespace\__storeI64($l7 + 10136, (namespace\__loadI64($l7 + 1120)));
namespace\__storeI64($l7 + 10128, (namespace\__loadI64($l7 + 1112)));
if (((((int)((((F1066::run(($l7 + 10128) & 0xFFFFFFFF)) & 255) === 0))) === 0))) { goto B5315; }
F284::run(($l7 + 1088) & 0xFFFFFFFF, ($l7 + 10128) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l7 + 1104));
namespace\__storeI64($l7 + 9920, $l8);
namespace\__storeI64($l7 + 9912, (namespace\__loadI64($l7 + 1096)));
namespace\__storeI64($l7 + 9904, (namespace\__loadI64($l7 + 1088)));
$l4 = (namespace\f66(($l7 + 9904) & 0xFFFFFFFF, 1233648));
if ((($l8 < 1))) { goto B5329; }
namespace\f64(($l7 + 9904) & 0xFFFFFFFF);
B5329:
if (((($l4 & 1) === 0))) { goto B5314; }
B5315:
F1126::run(($l7 + 5304) & 0xFFFFFFFF, ($l7 + 10128) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l7 + 10144)) < 1))) { goto B5338; }
namespace\f64(($l7 + 10128) & 0xFFFFFFFF);
B5338:
$l4 = ($l0 + 512) & 0xFFFFFFFF;
F1127::run($l4);
namespace\__copy($__bloodpdfEngineM, $l4, ($l7 + 5304) & 0xFFFFFFFF, 88);
F1127::run(($l0 + 424) & 0xFFFFFFFF);
namespace\__storeI64($l0 + 428, 0);
namespace\__storeI32($l0 + 424, 1098293);
namespace\__storeI64($l0 + 436, 0);
namespace\__storeI32($l0 + 444, 0);
namespace\__storeI64($l0 + 452, 0);
namespace\__storeI32($l0 + 448, 1098293);
namespace\__storeI64($l0 + 460, 0);
namespace\__storeI32($l0 + 468, 0);
namespace\__storeI64($l0 + 476, 0);
namespace\__storeI32($l0 + 472, 1098293);
namespace\__storeI64($l0 + 484, 0);
namespace\__storeI64($l0 + 492, 0);
namespace\__storeI64($l0 + 500, 1);
if ((((namespace\__loadI64($l0 + 2232)) < 1))) { goto B5361; }
namespace\f64(($l0 + 2216) & 0xFFFFFFFF);
B5361:
namespace\__storeI64($l0 + 2220, 0);
namespace\__storeI32($l0 + 2216, 1098293);
namespace\__storeI64($l0 + 2228, 0);
namespace\__storeI32($l0 + 2236, 0);
goto B691;
B5314:
namespace\__storeI64($l7 + 9864, (namespace\__loadI64($l7 + 10144)));
namespace\__storeI64($l7 + 9856, (namespace\__loadI64($l7 + 10136)));
namespace\__storeI64($l7 + 9848, (namespace\__loadI64($l7 + 10128)));
$l4 = ($l0 + 2216) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2232)) < 1))) { goto B5380; }
namespace\f64($l4);
B5380:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l7 + 9864)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l7 + 9856)));
namespace\__storeI64($l4, (namespace\__loadI64($l7 + 9848)));
F1127::run(($l0 + 512) & 0xFFFFFFFF);
namespace\__storeI64($l0 + 516, 0);
namespace\__storeI32($l0 + 512, 1098293);
namespace\__storeI64($l0 + 524, 0);
namespace\__storeI32($l0 + 532, 0);
namespace\__storeI64($l0 + 540, 0);
namespace\__storeI32($l0 + 536, 1098293);
namespace\__storeI64($l0 + 548, 0);
namespace\__storeI32($l0 + 556, 0);
namespace\__storeI64($l0 + 564, 0);
namespace\__storeI32($l0 + 560, 1098293);
namespace\__storeI64($l0 + 572, 0);
namespace\__storeI64($l0 + 580, 0);
namespace\__storeI64($l0 + 588, 1);
F1127::run(($l0 + 424) & 0xFFFFFFFF);
namespace\__storeI64($l0 + 428, 0);
namespace\__storeI32($l0 + 424, 1098293);
namespace\__storeI64($l0 + 436, 0);
namespace\__storeI32($l0 + 444, 0);
namespace\__storeI64($l0 + 452, 0);
namespace\__storeI32($l0 + 448, 1098293);
namespace\__storeI64($l0 + 460, 0);
namespace\__storeI32($l0 + 468, 0);
namespace\__storeI64($l0 + 476, 0);
namespace\__storeI32($l0 + 472, 1098293);
namespace\__storeI64($l0 + 484, 0);
namespace\__storeI64($l0 + 492, 0);
namespace\__storeI64($l0 + 500, 1);
goto B691;
B1196:
namespace\__storeI64($l7 + 8456, 0);
namespace\__storeI64($l7 + 8464, 0);
namespace\__storeI64($l7 + 8472, 0);
namespace\f65(($l7 + 968) & 0xFFFFFFFF, $l3);
$l15 = (namespace\__loadI64($l7 + 984));
namespace\__storeI64($l7 + 9152, $l15);
$l16 = (namespace\__loadI64($l7 + 976));
namespace\__storeI64($l7 + 9144, $l16);
namespace\__storeI64($l7 + 9136, (namespace\__loadI64($l7 + 968)));
F284::run(($l7 + 944) & 0xFFFFFFFF, ($l7 + 9136) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l7 + 960));
namespace\__storeI64($l7 + 9072, $l8);
$l11 = (namespace\__loadI64($l7 + 952));
namespace\__storeI64($l7 + 9064, $l11);
namespace\__storeI32($l7 + 9060, (namespace\__loadI32($l7 + 948)));
$l2 = (namespace\__loadI32($l7 + 944));
namespace\__storeI32($l7 + 9056, $l2);
$l4 = 0;
$l9 = (int)(($l8 < -6917529027641081856));
if ((((($l9) ? (((($l8 >> 56) & 255)) & 31) : $l11) !== 4))) { goto B5447; }
$l4 = (int)(((namespace\f21(($l9) ? (($l7 + 9056) & 0xFFFFFFFF) : $l2, 1058549, 4)) === 0));
B5447:
if ((($l8 < 1))) { goto B5454; }
namespace\f64(($l7 + 9056) & 0xFFFFFFFF);
B5454:
if ((($l4 === 0))) { goto B5462; }
if ((($l15 < 1))) { goto B5465; }
namespace\f64(($l7 + 9136) & 0xFFFFFFFF);
B5465:
namespace\__zero24($l7 + 4472);
goto B5461;
B5462:
$l8 = 0;
$l11 = (($l15 < -6917529027641081856)) ? (((($l15 >> 56) & 255)) & 31) : $l16;
if ((($l11 !== 0))) { goto B5476; }
$l8 = 0;
$l4 = 0;
if ((($l15 < 1))) { goto B5460; }
namespace\f64(($l7 + 9136) & 0xFFFFFFFF);
$l8 = 0;
goto B5460;
B5476:
$l9 = ($l7 + 5312) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l8 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B5496; }
$t1504 = namespace\__loadI32($l7 + 9136);
$l15 = (namespace\__loadI64($l7 + 9152));
$l4 = (((($l15 < -6917529027641081856)) ? (($l7 + 9136) & 0xFFFFFFFF) : $t1504) + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l2 = (namespace\__loadI328U($l4));
if ((($l2 === 34))) { goto B5495; }
if ((($l2 === 39))) { goto B5495; }
if ((($l2 > 32))) { goto B5494; }
if (((((((namespace\__shru64(4294981120, $l2)) & 0xFFFFFFFF)) & 1) === 0))) { goto B5494; }
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
continue 1;
B5496:
if ((((namespace\__loadI64($l7 + 9152)) < 1))) { goto B5516; }
namespace\f64(($l7 + 9136) & 0xFFFFFFFF);
B5516:
$l4 = (namespace\__loadI32($l7 + 8456));
$l8 = (namespace\__loadI64($l7 + 8464));
if ((($l8 === 0))) { goto B5493; }
if (((((F1128::run($l4, $l8)) & 1) === 0))) { goto B5493; }
namespace\__storeI64($l7 + 4488, (namespace\__loadI64($l7 + 8472)));
namespace\__storeI64($l7 + 4480, (namespace\__loadI64($l7 + 8464)));
namespace\__storeI64($l7 + 4472, (namespace\__loadI64($l7 + 8456)));
goto B5461;
B5495:
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l15 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l8 = $l15;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 !== $l8))) { goto B5544; }
$l8 = $l11;
goto B5492;
B5544:
if ((((namespace\__loadI328U($l4)) === $l2))) { goto B5492; }
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
continue 1;
}
B5494:
if ((($l15 < 1))) { goto B5489; }
namespace\f64(($l7 + 9136) & 0xFFFFFFFF);
goto B5489;
B5493:
$l11 = (namespace\__loadI64($l7 + 8472));
goto B5459;
B5492:
namespace\f67(($l7 + 920) & 0xFFFFFFFF, ($l7 + 9136) & 0xFFFFFFFF, $l15, $l8);
namespace\__storeI64($l7 + 8912, (namespace\__loadI64($l7 + 936)));
namespace\__storeI64($l7 + 8904, (namespace\__loadI64($l7 + 928)));
namespace\__storeI64($l7 + 8896, (namespace\__loadI64($l7 + 920)));
F1129::run(($l7 + 5304) & 0xFFFFFFFF, ($l7 + 8896) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l7 + 8912)) < 1))) { goto B5575; }
namespace\f64(($l7 + 8896) & 0xFFFFFFFF);
B5575:
if ((((namespace\__loadI328U($l7 + 5304)) === 0))) { goto B5581; }
$l8 = namespace\__add64($l8, (((int)((($l8 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN))))));
$l4 = (namespace\f69(($l7 + 8456) & 0xFFFFFFFF, 24, 4018314813));
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l9 + 16)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l9 + 8)));
namespace\__storeI64($l4, (namespace\__loadI64($l9)));
continue 1;
B5581:
break;
}
if ((((namespace\__loadI64($l7 + 9152)) < 1))) { goto B5489; }
namespace\f64(($l7 + 9136) & 0xFFFFFFFF);
B5489:
$l11 = (namespace\__loadI64($l7 + 8472));
$l8 = (namespace\__loadI64($l7 + 8464));
$l4 = (namespace\__loadI32($l7 + 8456));
goto B5459;
B5461:
$t1542 = namespace\__loadI32($l0 + 2192);
$t1543 = namespace\__loadI64($l0 + 2200);
$t1544 = namespace\__loadI64($l0 + 2208);
F1115::run($t1542, $t1543, $t1544);
namespace\__storeI64($l0 + 2208, (namespace\__loadI64($l7 + 4488)));
namespace\__storeI64($l0 + 2200, (namespace\__loadI64($l7 + 4480)));
namespace\__storeI64($l0 + 2192, (namespace\__loadI64($l7 + 4472)));
$l9 = 1;
goto B99;
B5460:
$l11 = 0;
B5459:
F1115::run($l4, $l8, $l11);
$l9 = 0;
goto B99;
B1195:
F1130::run(($l0 + 512) & 0xFFFFFFFF, $l3);
$l9 = 1;
goto B99;
B1194:
F1131::run(($l0 + 512) & 0xFFFFFFFF, $l3);
$l9 = 1;
goto B99;
B1193:
F1130::run(($l0 + 424) & 0xFFFFFFFF, $l3);
$l9 = 1;
goto B99;
B1192:
F1131::run(($l0 + 424) & 0xFFFFFFFF, $l3);
$l9 = 1;
goto B99;
B1191:
$l8 = (F1066::run($l4));
if (((($l8 & 255) !== 1))) { goto B99; }
namespace\__storeI6432($l0 + 3016, (($l8 >> 32) & 4294967295));
$l9 = 1;
goto B99;
B1190:
$l12 = ($l0 + 1328) & 0xFFFFFFFF;
F962::run($l12, 1220920);
$t1551 = (namespace\f63(1220944, $l4));
if ($t1551 === 0) { goto B5659; } elseif ($t1551 === 1) { goto B5658; } elseif ($t1551 === 2) { goto B5657; } else { goto B5656; }
B5659:
namespace\__storeI64($l0 + 2888, 0);
namespace\__storeI64($l0 + 2880, 0);
namespace\__storeI64($l0 + 2048, 0);
namespace\__storeI64($l0 + 2056, 0);
namespace\__storeI328($l0 + 2064, 0);
goto B1137;
B5658:
namespace\__storeI64($l0 + 2888, 4607182418800017408);
namespace\__storeI64($l0 + 2880, 4607182418800017408);
namespace\__storeI64($l0 + 2048, 0);
namespace\__storeI64($l0 + 2056, 0);
namespace\__storeI328($l0 + 2064, 0);
goto B1137;
B5657:
namespace\__storeI64($l0 + 2888, 4607182418800017408);
namespace\__storeI64($l0 + 2880, 0);
namespace\__storeI64($l0 + 2048, 0);
namespace\__storeI64($l0 + 2056, 0);
namespace\__storeI328($l0 + 2064, 0);
goto B1137;
B5656:
namespace\f968(($l7 + 8456) & 0xFFFFFFFF, $l3);
$l16 = (namespace\__loadI64($l7 + 8464));
if ((namespace\__ltu64(-4, ((\is_int($v64 = $l16 + -4) ? $v64 : namespace\__add64($l16, -4)))))) { goto B5686; }
$t1554 = namespace\__loadI32($l7 + 8456);
$t1555 = namespace\__loadI64($l7 + 8472);
namespace\f315($t1554, $l16, $t1555);
goto B1182;
B5686:
namespace\__zero24($l7 + 9136);
namespace\__storeI64($l7 + 8900, 0);
namespace\__storeI32($l7 + 8896, 1098293);
namespace\__storeI64($l7 + 8908, 0);
namespace\__storeI32($l7 + 8916, 0);
$l13 = ($l7 + 5329) & 0xFFFFFFFF;
$l70 = (namespace\__loadI64($l7 + 8472));
$l1 = (namespace\__loadI32($l7 + 8456));
$l3 = 0;
$l8 = 0;
$l2 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l4 = ($l1 + (namespace\__mul32((($l8 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l16 === $l8))) { goto B5722; }
F284::run(($l7 + 896) & 0xFFFFFFFF, $l4);
$l11 = (namespace\__loadI64($l7 + 912));
namespace\__storeI64($l7 + 9072, $l11);
$l15 = (namespace\__loadI64($l7 + 904));
namespace\__storeI64($l7 + 9064, $l15);
namespace\__storeI32($l7 + 9060, (namespace\__loadI32($l7 + 900)));
$l9 = (namespace\__loadI32($l7 + 896));
namespace\__storeI32($l7 + 9056, $l9);
$l10 = (int)(($l11 < -6917529027641081856));
$l63 = ($l10) ? (((($l11 >> 56) & 255)) & 31) : $l15;
$l15 = (\is_int($v64 = $l63 + -4) ? $v64 : namespace\__add64($l63, -4));
if ((((3 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B5717; }
$l9 = ($l10) ? (($l7 + 9056) & 0xFFFFFFFF) : $l9;
$t1564 = ($l15 & 0xFFFFFFFF);
if ($t1564 === 0) { goto B5721; } elseif ($t1564 === 1) { goto B5717; } elseif ($t1564 === 2) { goto B5717; } elseif ($t1564 === 3) { goto B5720; } else { goto B5721; }
B5722:
namespace\f315($l1, $l16, $l70);
$l8 = (namespace\__loadI64($l7 + 9144));
$l4 = (int)(($l8 !== 0));
if (($l4)) { goto B5718; }
if (($l3 & 255)) { goto B5718; }
if ((((namespace\__loadI64($l7 + 8912)) < 1))) { goto B5754; }
namespace\f64(($l7 + 8896) & 0xFFFFFFFF);
B5754:
if ((((namespace\__loadI64($l7 + 9152)) === 0))) { goto B1182; }
namespace\f80((namespace\__loadI6432U($l7 + 9136)));
goto B1182;
B5721:
if ((((namespace\f21($l9, 1054634, 4)) === 0))) { goto B5719; }
goto B5717;
B5720:
if (((namespace\f21($l9, 1051196, 7)))) { goto B5717; }
B5719:
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
if (((($l3 & 255) === 0))) { goto B5777; }
if ((($l11 < 1))) { goto B5780; }
namespace\f64(($l7 + 9056) & 0xFFFFFFFF);
B5780:
namespace\f315($l1, $l16, $l70);
if ((((namespace\__loadI64($l7 + 8912)) < 1))) { goto B5786; }
namespace\f64(($l7 + 8896) & 0xFFFFFFFF);
B5786:
if ((((namespace\__loadI64($l7 + 9152)) === 0))) { goto B1182; }
namespace\f80((namespace\__loadI6432U($l7 + 9136)));
goto B1182;
B5777:
$l4 = (int)(((namespace\__loadI64($l7 + 9144)) !== 0));
$l14 = 0;
if ((($l63 !== 7))) { goto B5802; }
$l14 = ((namespace\f21($l9, 1051196, 7))) ? 0 : 9;
B5802:
$l2 = $l4 | $l2;
$l21 = 0.0;
$l3 = 1;
$l19 = 0.0;
if ((($l11 < 1))) { continue 2; }
namespace\f64(($l7 + 9056) & 0xFFFFFFFF);
$l19 = 0.0;
continue 2;
B5718:
if (($l4)) { goto B5821; }
namespace\__storeI64($l0 + 2880, 4607182418800017408);
$l11 = (namespace\__loadI64($l7 + 9152));
goto B5820;
B5821:
$l4 = (namespace\__loadI32($l7 + 9136));
namespace\__storeF64($l0 + 2880, (namespace\__loadF64($l4)));
$l11 = (namespace\__loadI64($l7 + 9152));
if ((($l8 === 1))) { goto B5820; }
$l20 = (namespace\__loadF64((($l4 + 8) & 0xFFFFFFFF)));
if (((((int)(($l11 === 0))) === 0))) { goto B5819; }
goto B5818;
B5820:
if (((((int)(($l11 === 0))) === 0))) { goto B5843; }
$l20 = 1.0;
goto B5818;
B5843:
$l20 = 1.0;
$l4 = (namespace\__loadI32($l7 + 9136));
B5819:
namespace\f80($l4);
B5818:
namespace\__storeF64($l0 + 2888, $l20);
if (($l3 & 255)) { goto B5857; }
$l14 = 2;
$l21 = 0.0;
$l19 = 0.0;
goto B5856;
B5857:
namespace\__storeI32($l7 + 5307, (namespace\__loadI32($l7 + 10243)));
namespace\__storeI32($l7 + 5304, (namespace\__loadI32($l7 + 10240)));
B5856:
namespace\__storeI328($l0 + 2064, $l14);
namespace\__storeF64($l0 + 2056, $l19);
namespace\__storeF64($l0 + 2048, $l21);
namespace\__storeI32($l0 + 2065, (namespace\__loadI32($l7 + 5304)));
namespace\__storeI32($l0 + 2068, (namespace\__loadI32($l7 + 5307)));
$l8 = (namespace\__loadI64($l7 + 8912));
$t1604 = namespace\__loadI64($l7 + 8904);
if (((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t1604) === 0))) { goto B5877; }
F966::run($l12, 1220920, ($l7 + 8896) & 0xFFFFFFFF, $l6);
if ((($l8 < 1))) { goto B1137; }
namespace\f64(($l7 + 8896) & 0xFFFFFFFF);
goto B1137;
B5877:
if ((($l8 < 1))) { goto B1137; }
namespace\f64(($l7 + 8896) & 0xFFFFFFFF);
goto B1137;
B5717:
F925::run(($l7 + 880) & 0xFFFFFFFF, ($l7 + 9056) & 0xFFFFFFFF);
$l11 = (namespace\__loadI64($l7 + 888));
$l15 = (namespace\__loadI64($l7 + 880));
if ((((namespace\__loadI64($l7 + 9072)) < 1))) { goto B5899; }
namespace\f64(($l7 + 9056) & 0xFFFFFFFF);
B5899:
$l63 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
if ((($l15 !== 1))) { goto B5714; }
$l20 = \unpack('e', \pack('q', $l11))[1];
if (((((((int)(($l20 < (0.0)))) | $l2) & 1) === 0))) { goto B5908; }
namespace\f315($l1, $l16, $l70);
if ((((namespace\__loadI64($l7 + 8912)) < 1))) { goto B5913; }
namespace\f64(($l7 + 8896) & 0xFFFFFFFF);
B5913:
if ((((namespace\__loadI64($l7 + 9152)) === 0))) { goto B1182; }
namespace\f80((namespace\__loadI6432U($l7 + 9136)));
goto B1182;
B5908:
$t1619 = namespace\__loadI64($l7 + 9144);
if ((((1 ^ \PHP_INT_MIN) < ($t1619 ^ \PHP_INT_MIN)))) { goto B5926; }
namespace\__storeI64((namespace\f69(($l7 + 9136) & 0xFFFFFFFF, 8, 1969480345)), $l11);
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
$l2 = 0;
continue 1;
B5926:
break;
}
if (($l3 & 255)) { goto B5939; }
$l21 = 0.0;
$l3 = 1;
$l19 = 0.0;
$l14 = 1;
$l8 = $l63;
$l2 = 1;
if ((($l20 == (0.0)))) { continue 1; }
namespace\f315($l1, $l16, $l70);
if ((((namespace\__loadI64($l7 + 8912)) < 1))) { goto B5951; }
namespace\f64(($l7 + 8896) & 0xFFFFFFFF);
B5951:
if ((((namespace\__loadI64($l7 + 9152)) === 0))) { goto B1182; }
namespace\f80((namespace\__loadI6432U($l7 + 9136)));
goto B1182;
B5939:
namespace\f315($l1, $l16, $l70);
if ((((namespace\__loadI64($l7 + 8912)) < 1))) { goto B5965; }
namespace\f64(($l7 + 8896) & 0xFFFFFFFF);
B5965:
if ((((namespace\__loadI64($l7 + 9152)) === 0))) { goto B1182; }
namespace\f80((namespace\__loadI6432U($l7 + 9136)));
goto B1182;
B5714:
F1092::run(($l7 + 5304) & 0xFFFFFFFF, $l4, $l6, 1);
if ((((namespace\__loadI328U($l7 + 5304)) === 1))) { goto B5979; }
namespace\f315($l1, $l16, $l70);
if ((((namespace\__loadI64($l7 + 8912)) < 1))) { goto B5984; }
namespace\f64(($l7 + 8896) & 0xFFFFFFFF);
B5984:
if ((((namespace\__loadI64($l7 + 9152)) === 0))) { goto B1182; }
namespace\f80((namespace\__loadI6432U($l7 + 9136)));
goto B1182;
B5979:
namespace\__storeI32($l7 + 10184, (namespace\__loadI32($l13)));
namespace\__storeI32($l7 + 10187, (namespace\__loadI32($l13 + 3)));
if (((($l3 & 255) === 0))) { goto B6001; }
namespace\f315($l1, $l16, $l70);
if ((((namespace\__loadI64($l7 + 8912)) < 1))) { goto B6005; }
namespace\f64(($l7 + 8896) & 0xFFFFFFFF);
B6005:
if ((((namespace\__loadI64($l7 + 9152)) === 0))) { goto B1182; }
namespace\f80((namespace\__loadI6432U($l7 + 9136)));
goto B1182;
B6001:
$l14 = (namespace\__loadI328U($l7 + 5328));
$l19 = (namespace\__loadF64($l7 + 5320));
$l21 = (namespace\__loadF64($l7 + 5312));
namespace\__storeI32($l7 + 10240, (namespace\__loadI32($l7 + 10184)));
namespace\__storeI32($l7 + 10243, (namespace\__loadI32($l7 + 10187)));
namespace\__storeI64($l7 + 9296, (namespace\__loadI64($l4)));
namespace\__storeI64($l7 + 9304, (namespace\__loadI64($l4 + 8)));
$l8 = (namespace\__loadI64($l4 + 16));
namespace\__storeI64($l7 + 9312, $l8);
$l11 = (namespace\__loadI64($l7 + 9144));
if ((($l8 > 0))) { goto B6038; }
if ((($l8 !== -5764607523034234880))) { goto B6037; }
B6038:
namespace\f115(($l7 + 9296) & 0xFFFFFFFF);
B6037:
$l4 = (int)(($l11 !== 0));
if ((((namespace\__loadI64($l7 + 8912)) < 1))) { goto B6047; }
namespace\f64(($l7 + 8896) & 0xFFFFFFFF);
B6047:
$l2 = $l4 | $l2;
namespace\__storeI64($l7 + 8912, (namespace\__loadI64($l7 + 9312)));
namespace\__storeI64($l7 + 8904, (namespace\__loadI64($l7 + 9304)));
namespace\__storeI64($l7 + 8896, (namespace\__loadI64($l7 + 9296)));
$l3 = 1;
$l8 = $l63;
continue 1;
}
B1189:
$t1665 = namespace\__loadI328U($l0 + 3098);
$l4 = (F921::run($l4)) & 255;
namespace\__storeI328($l0 + 3098, (($l4 === 9)) ? $t1665 : $l4);
$l9 = 1;
goto B99;
B1188:
$t1667 = namespace\__loadI328U($l0 + 3097);
$l4 = (F1132::run($l4)) & 255;
namespace\__storeI328($l0 + 3097, (($l4 === 8)) ? $t1667 : $l4);
$l9 = 1;
goto B99;
B1187:
$l4 = (F61::run($l4)) & 255;
if ((($l4 === 12))) { goto B99; }
namespace\__storeI328($l0 + 3096, $l4);
$l9 = 1;
goto B99;
B1186:
namespace\f968(($l7 + 4704) & 0xFFFFFFFF, $l4);
$l10 = (namespace\__loadI32($l7 + 4704));
$l11 = (namespace\__loadI64($l7 + 4712));
if ((namespace\__ltu64(((\is_int($v64 = $l11 + -3) ? $v64 : namespace\__add64($l11, -3))), -2))) { goto B1042; }
$l12 = 0;
$l8 = 0;
$l16 = (namespace\__loadI64($l7 + 4720));
$l1 = 0;
$l2 = 0;
$l9 = 0;
goto B1043;
B1185:
$t1676 = (namespace\f63(1219792, $l4));
if ($t1676 === 0) { goto B1039; } elseif ($t1676 === 1) { goto B1040; } elseif ($t1676 === 2) { goto B1041; } else { goto B99; }
B1184:
$t1678 = (namespace\f63(1220296, $l4));
if ($t1678 === 0) { goto B1035; } elseif ($t1678 === 1) { goto B1036; } elseif ($t1678 === 2) { goto B1037; } elseif ($t1678 === 3) { goto B1038; } else { goto B99; }
B1183:
namespace\f968(($l7 + 8456) & 0xFFFFFFFF, $l3);
$l16 = (namespace\__loadI64($l7 + 8464));
if ((($l16 !== 0))) { goto B6112; }
$t1681 = namespace\__loadI32($l7 + 8456);
$t1682 = namespace\__loadI64($l7 + 8472);
namespace\f315($t1681, 0, $t1682);
goto B1182;
B6112:
namespace\__storeI64($l7 + 9140, 0);
namespace\__storeI32($l7 + 9136, 1098293);
namespace\__storeI64($l7 + 9148, 0);
namespace\__storeI32($l7 + 9156, 0);
namespace\__storeI64($l7 + 8900, 0);
namespace\__storeI32($l7 + 8896, 1098293);
namespace\__storeI64($l7 + 8908, 0);
namespace\__storeI32($l7 + 8916, 0);
namespace\__storeI64($l7 + 9060, 0);
namespace\__storeI32($l7 + 9056, 1098293);
namespace\__storeI64($l7 + 9068, 0);
namespace\__storeI32($l7 + 9076, 0);
$l12 = ($l7 + 5312) & 0xFFFFFFFF;
$l10 = (($l7 + 8896) & 0xFFFFFFFF) | 4;
$l3 = (($l7 + 9136) & 0xFFFFFFFF) | 4;
$l63 = (namespace\__loadI64($l7 + 8472));
$l11 = $l16;
$l14 = (namespace\__loadI32($l7 + 8456));
$l4 = $l14;
$l6 = 0;
$l1 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === 0))) { goto B6152; }
F284::run(($l7 + 840) & 0xFFFFFFFF, $l4);
$l8 = (namespace\__loadI64($l7 + 856));
namespace\__storeI64($l7 + 9312, $l8);
$l15 = (namespace\__loadI64($l7 + 848));
namespace\__storeI64($l7 + 9304, $l15);
namespace\__storeI32($l7 + 9300, (namespace\__loadI32($l7 + 844)));
$l2 = (namespace\__loadI32($l7 + 840));
namespace\__storeI32($l7 + 9296, $l2);
$l9 = (int)(($l8 < -6917529027641081856));
$l15 = namespace\__add64((($l9) ? (((($l8 >> 56) & 255)) & 31) : $l15), -6);
if ((((1 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B6167; }
$l2 = ($l9) ? (($l7 + 9296) & 0xFFFFFFFF) : $l2;
$t1691 = ($l15 & 0xFFFFFFFF);
if ($t1691 === 0) { goto B6173; } elseif ($t1691 === 1) { goto B6174; } else { goto B6173; }
B6174:
if (((namespace\f21($l2, 1059523, 7)))) { goto B6167; }
$l6 = 0;
if ((($l8 < 1))) { goto B6147; }
namespace\f64(($l7 + 9296) & 0xFFFFFFFF);
goto B6147;
B6173:
if ((((namespace\f21($l2, 1059537, 6)) === 0))) { goto B6148; }
B6167:
if (((((namespace\f66(($l7 + 9296) & 0xFFFFFFFF, 1240776)) & 1) === 0))) { goto B6191; }
if ((($l8 < 1))) { goto B6195; }
namespace\f64(($l7 + 9296) & 0xFFFFFFFF);
B6195:
F1095::run(($l7 + 816) & 0xFFFFFFFF, $l4, 0);
$l8 = (namespace\__loadI64($l7 + 832));
namespace\__storeI64($l7 + 10256, $l8);
$l15 = (namespace\__loadI64($l7 + 824));
namespace\__storeI64($l7 + 10248, $l15);
namespace\__storeI64($l7 + 10240, (namespace\__loadI64($l7 + 816)));
if (((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l15) === 0))) { goto B6209; }
if ((((namespace\__loadI64($l7 + 9072)) < 1))) { goto B6212; }
namespace\f64(($l7 + 9056) & 0xFFFFFFFF);
B6212:
namespace\__storeI64($l7 + 9072, (namespace\__loadI64($l7 + 10256)));
namespace\__storeI64($l7 + 9064, (namespace\__loadI64($l7 + 10248)));
namespace\__storeI64($l7 + 9056, (namespace\__loadI64($l7 + 10240)));
goto B6147;
B6209:
if ((($l8 < 1))) { goto B6226; }
namespace\f64(($l7 + 10240) & 0xFFFFFFFF);
B6226:
namespace\f315($l14, $l16, $l63);
if ((((namespace\__loadI64($l7 + 9072)) < 1))) { goto B6232; }
namespace\f64(($l7 + 9056) & 0xFFFFFFFF);
B6232:
if ((((namespace\__loadI64($l7 + 8912)) < 1))) { goto B6238; }
namespace\f64(($l7 + 8896) & 0xFFFFFFFF);
B6238:
if ((((namespace\__loadI64($l7 + 9152)) < 1))) { goto B1182; }
namespace\f64(($l7 + 9136) & 0xFFFFFFFF);
goto B1182;
B6191:
F1107::run(($l7 + 5304) & 0xFFFFFFFF, $l4);
if ((((namespace\__loadI328U($l7 + 5304)) === 0))) { goto B6149; }
if ((((namespace\__loadI64($l7 + 9312)) < 1))) { goto B6254; }
namespace\f64(($l7 + 9296) & 0xFFFFFFFF);
B6254:
if ((((namespace\__loadI64($l7 + 9152)) >= 1))) { goto B6151; }
goto B6150;
B6152:
namespace\f315($l14, $l16, $l63);
namespace\__storeI328($l0 + 3092, $l1);
$l4 = ($l0 + 2000) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2016)) < 1))) { goto B6268; }
namespace\f64($l4);
B6268:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l7 + 9152)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l7 + 9144)));
namespace\__storeI64($l4, (namespace\__loadI64($l7 + 9136)));
$l4 = ($l0 + 2648) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2664)) < 1))) { goto B6281; }
namespace\f64($l4);
B6281:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l7 + 8912)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l7 + 8904)));
namespace\__storeI64($l4, (namespace\__loadI64($l7 + 8896)));
$l9 = 1;
namespace\__storeI328($l0 + 3093, $l6 & 1);
$l4 = ($l0 + 2024) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2040)) < 1))) { goto B6296; }
namespace\f64($l4);
B6296:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l7 + 9072)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l7 + 9064)));
namespace\__storeI64($l4, (namespace\__loadI64($l7 + 9056)));
goto B99;
B6151:
namespace\f64(($l7 + 9136) & 0xFFFFFFFF);
B6150:
namespace\__storeI64($l7 + 9152, (namespace\__loadI64($l12 + 16)));
namespace\__storeI64($l7 + 9144, (namespace\__loadI64($l12 + 8)));
namespace\__storeI64($l7 + 9136, (namespace\__loadI64($l12)));
if ((((namespace\__loadI64($l7 + 8912)) < 1))) { goto B6318; }
namespace\f64(($l7 + 8896) & 0xFFFFFFFF);
B6318:
namespace\__storeI64($l10, 0);
namespace\__storeI64($l10 + 8, 0);
namespace\__storeI32($l10 + 16, 0);
namespace\__storeI32($l7 + 8896, 1098293);
$l1 = 20;
goto B6147;
B6149:
$l1 = (F1133::run(($l7 + 9296) & 0xFFFFFFFF)) & 255;
if ((((namespace\__loadI64($l7 + 9312)) < 1))) { goto B6333; }
namespace\f64(($l7 + 9296) & 0xFFFFFFFF);
B6333:
if ((($l1 === 21))) { goto B6339; }
if ((((namespace\__loadI64($l7 + 9152)) < 1))) { goto B6342; }
namespace\f64(($l7 + 9136) & 0xFFFFFFFF);
B6342:
namespace\__storeI64($l3, 0);
namespace\__storeI64($l3 + 8, 0);
namespace\__storeI32($l3 + 16, 0);
namespace\__storeI32($l7 + 9136, 1098293);
if ((((namespace\__loadI64($l7 + 8912)) < 1))) { goto B6352; }
namespace\f64(($l7 + 8896) & 0xFFFFFFFF);
B6352:
namespace\__storeI64($l10, 0);
namespace\__storeI64($l10 + 8, 0);
namespace\__storeI32($l10 + 16, 0);
namespace\__storeI32($l7 + 8896, 1098293);
goto B6147;
B6339:
if (((namespace\f325($l4, 1235928)) & 1)) { goto B6364; }
if ((((namespace\__loadI64($l7 + 9152)) < 1))) { goto B6368; }
namespace\f64(($l7 + 9136) & 0xFFFFFFFF);
B6368:
namespace\__storeI64($l3, 0);
namespace\__storeI64($l3 + 8, 0);
namespace\__storeI32($l3 + 16, 0);
namespace\__storeI32($l7 + 9136, 1098293);
namespace\__storeI64($l7 + 10184, (namespace\__loadI64($l4)));
namespace\__storeI64($l7 + 10192, (namespace\__loadI64($l4 + 8)));
$l8 = (namespace\__loadI64($l4 + 16));
namespace\__storeI64($l7 + 10200, $l8);
if ((($l8 > 0))) { goto B6386; }
if ((($l8 !== -5764607523034234880))) { goto B6385; }
B6386:
namespace\f115(($l7 + 10184) & 0xFFFFFFFF);
B6385:
if ((((namespace\__loadI64($l7 + 8912)) < 1))) { goto B6394; }
namespace\f64(($l7 + 8896) & 0xFFFFFFFF);
B6394:
namespace\__storeI64($l7 + 8912, (namespace\__loadI64($l7 + 10200)));
namespace\__storeI64($l7 + 8904, (namespace\__loadI64($l7 + 10192)));
namespace\__storeI64($l7 + 8896, (namespace\__loadI64($l7 + 10184)));
$l1 = 4;
goto B6147;
B6364:
namespace\f315($l14, $l16, $l63);
if ((((namespace\__loadI64($l7 + 9072)) < 1))) { goto B6410; }
namespace\f64(($l7 + 9056) & 0xFFFFFFFF);
B6410:
if ((((namespace\__loadI64($l7 + 8912)) < 1))) { goto B6416; }
namespace\f64(($l7 + 8896) & 0xFFFFFFFF);
B6416:
if ((((namespace\__loadI64($l7 + 9152)) < 1))) { goto B1182; }
namespace\f64(($l7 + 9136) & 0xFFFFFFFF);
goto B1182;
B6148:
$l6 = 1;
if ((($l8 < 1))) { goto B6147; }
namespace\f64(($l7 + 9296) & 0xFFFFFFFF);
B6147:
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
B1182:
$l9 = 0;
goto B99;
B1181:
$t1772 = (namespace\f63(1220824, $l4));
if ($t1772 === 0) { goto B1033; } elseif ($t1772 === 1) { goto B1034; } else { goto B99; }
B1180:
F1107::run(($l7 + 4752) & 0xFFFFFFFF, $l3);
if ((((namespace\__loadI328U($l7 + 4752)) === 0))) { goto B1032; }
namespace\__storeI328($l0 + 3092, 20);
$l4 = ($l0 + 2000) & 0xFFFFFFFF;
$l2 = ($l7 + 4760) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2016)) >= 1))) { goto B1031; }
goto B1030;
B1179:
$t1778 = (namespace\f63(1219744, $l4));
if ($t1778 === 0) { goto B1026; } elseif ($t1778 === 1) { goto B1027; } elseif ($t1778 === 2) { goto B1028; } else { goto B99; }
B1178:
if ((($l11 !== 9))) { goto B1025; }
namespace\__storeI328($l0 + 3086, (int)(((namespace\f21($l14, 1056045, 9)) === 0)));
$l4 = 0;
goto B1024;
B1177:
$l9 = 0;
$l4 = (namespace\f63(1220200, $l4));
if (((($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) < namespace\__s32(0)))) { goto B99; }
namespace\__storeI328($l0 + 3130, (($l4 < 5)) ? $l4 : 5);
$l9 = 1;
goto B99;
B1176:
$t1784 = (namespace\f63(1220176, $l4));
if ($t1784 === 0) { goto B1021; } elseif ($t1784 === 1) { goto B1022; } else { goto B99; }
B1175:
$l9 = 0;
$l4 = (namespace\f63(1219840, $l4));
if (((($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) < namespace\__s32(0)))) { goto B99; }
namespace\__storeI328($l0 + 3122, (($l4 < 6)) ? $l4 : 6);
$l9 = 1;
goto B99;
B1174:
$t1788 = (namespace\f63(1220704, $l4));
if ($t1788 === 0) { goto B1018; } elseif ($t1788 === 1) { goto B1019; } else { goto B99; }
B1173:
if ((($l11 === 4))) { goto B1017; }
if ((($l11 !== 9))) { goto B1016; }
if (((namespace\f21($l14, 1051049, 9)))) { goto B1016; }
$l9 = 1;
namespace\__storeI328($l0 + 3124, 1);
namespace\__storeI64($l0 + 2960, 0);
namespace\__storeI64($l0 + 2968, 0);
goto B99;
B1172:
$l4 = (F1134::run($l4)) & 255;
if ((($l4 === 5))) { goto B99; }
namespace\__storeI328($l0 + 3123, $l4);
$l9 = 1;
goto B99;
B1171:
$t1795 = namespace\__loadI32($l0 + 3052);
$l8 = (F1135::run($l3, $t1795));
if (((($l8 & 255) !== 1))) { goto B99; }
$l9 = 1;
namespace\__storeI328($l0 + 3043, 1);
namespace\__storeI6432($l0 + 3044, (($l8 >> 8) & 72057594037927935));
goto B99;
B1170:
namespace\f968(($l7 + 8456) & 0xFFFFFFFF, $l3);
$l17 = (namespace\__loadI32($l7 + 8456));
$l63 = (namespace\__loadI64($l7 + 8464));
if ((($l63 !== 0))) { goto B6528; }
$t1801 = namespace\__loadI64($l7 + 8472);
namespace\f315($l17, 0, $t1801);
goto B99;
B6528:
$l13 = (namespace\__loadI32($l0 + 3052));
$l10 = 0;
$l20 = 0.0;
$l70 = (namespace\__loadI64($l7 + 8472));
$l11 = $l63;
$l4 = $l17;
$l12 = 0;
$l19 = 0.0;
$l5 = 0;
$l18 = 0;
$l1 = 0;
$l3 = 0;
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === 0))) { goto B6561; }
F284::run(($l7 + 768) & 0xFFFFFFFF, $l4);
$l8 = (namespace\__loadI64($l7 + 784));
namespace\__storeI64($l7 + 9152, $l8);
$l15 = (namespace\__loadI64($l7 + 776));
namespace\__storeI64($l7 + 9144, $l15);
namespace\__storeI32($l7 + 9140, (namespace\__loadI32($l7 + 772)));
$l2 = (namespace\__loadI32($l7 + 768));
namespace\__storeI32($l7 + 9136, $l2);
$l9 = (int)(($l8 < -6917529027641081856));
$l2 = ($l9) ? (($l7 + 9136) & 0xFFFFFFFF) : $l2;
$l16 = ($l9) ? (((($l8 >> 56) & 255)) & 31) : $l15;
$l15 = (\is_int($v64 = $l16 + -4) ? $v64 : namespace\__add64($l16, -4));
if ((((8 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B6556; }
$t1810 = ($l15 & 0xFFFFFFFF);
if ($t1810 === 0) { goto B6557; } elseif ($t1810 === 1) { goto B6556; } elseif ($t1810 === 2) { goto B6556; } elseif ($t1810 === 3) { goto B6556; } elseif ($t1810 === 4) { goto B6558; } elseif ($t1810 === 5) { goto B6560; } elseif ($t1810 === 6) { goto B6556; } elseif ($t1810 === 7) { goto B6556; } elseif ($t1810 === 8) { goto B6559; } else { goto B6557; }
B6561:
namespace\f315($l17, $l63, $l70);
namespace\__storeI328($l0 + 3123, $l10);
namespace\__storeI328($l0 + 3085, $l1 & 1);
namespace\__storeI328($l0 + 3084, $l3 & 1);
namespace\__storeI328($l0 + 3083, $l14 & 1);
namespace\__storeI32($l0 + 3044, $l18);
namespace\__storeI328($l0 + 3043, $l5);
namespace\__storeI328($l0 + 3124, $l12 & 1);
namespace\__storeF64($l0 + 2960, $l19);
namespace\__storeF64($l0 + 2968, $l20);
goto B691;
B6560:
if (((namespace\f21($l2, 1058563, 9)))) { goto B6556; }
$l14 = 1;
if ((($l8 < 1))) { goto B6554; }
namespace\f64(($l7 + 9136) & 0xFFFFFFFF);
goto B6554;
B6559:
if (((namespace\f21($l2, 1056978, 12)))) { goto B6556; }
$l3 = 1;
if ((($l8 < 1))) { goto B6554; }
namespace\f64(($l7 + 9136) & 0xFFFFFFFF);
goto B6554;
B6558:
if ((((namespace\__loadI64($l2)) !== 7308895159765530223))) { goto B6556; }
$l1 = 1;
if ((($l8 < 1))) { goto B6554; }
namespace\f64(($l7 + 9136) & 0xFFFFFFFF);
goto B6554;
B6557:
if ((((namespace\__loadI32($l2)) === 1701736302))) { goto B6555; }
B6556:
$l9 = (F1134::run(($l7 + 9136) & 0xFFFFFFFF)) & 255;
if ((($l9 === 5))) { goto B6629; }
if ((($l8 < 1))) { goto B6628; }
namespace\f64(($l7 + 9136) & 0xFFFFFFFF);
goto B6628;
B6629:
$l9 = 0;
if ((($l16 === 4))) { goto B6643; }
if ((($l16 !== 9))) { goto B6642; }
$l9 = (int)(((namespace\f21($l2, 1051049, 9)) === 0));
goto B6642;
B6643:
if (((namespace\f21($l2, 1054634, 4)))) { goto B6642; }
$l12 = 0;
$l20 = 0.0;
if ((($l8 < 1))) { goto B6641; }
namespace\f64(($l7 + 9136) & 0xFFFFFFFF);
goto B6641;
B6642:
if ((($l8 < 1))) { goto B6662; }
namespace\f64(($l7 + 9136) & 0xFFFFFFFF);
B6662:
if ((($l9 === 0))) { goto B6640; }
$l20 = 0.0;
$l12 = 1;
B6641:
$l19 = 0.0;
goto B6554;
B6640:
$l8 = (F1135::run($l4, $l13));
if (((($l8 & 255) !== 1))) { goto B6675; }
$l18 = (((($l8 >> 8) & 72057594037927935)) & 0xFFFFFFFF);
$l5 = 1;
goto B6554;
B6675:
F927::run(($l7 + 5304) & 0xFFFFFFFF, $l4, $l6);
if ((((namespace\__loadI328U($l7 + 5304)) !== 1))) { goto B6685; }
$l20 = (namespace\__loadF64($l7 + 5320));
$l12 = 0;
$l19 = 0.0;
$t1839 = ((namespace\__loadI328U($l7 + 5328)) + 4294967295) & 0xFFFFFFFF;
if ($t1839 === 0) { goto B6693; } elseif ($t1839 === 1) { goto B6554; } else { goto B6685; }
B6693:
$l19 = (namespace\__loadF64($l7 + 5312));
$l20 = 0.0;
goto B6554;
B6685:
namespace\f315($l17, $l63, $l70);
goto B104;
B6628:
$l10 = $l9;
goto B6554;
B6555:
$l1 = 0;
if ((($l8 < 1))) { goto B6710; }
namespace\f64(($l7 + 9136) & 0xFFFFFFFF);
B6710:
$l3 = 0;
$l14 = 0;
B6554:
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
B1169:
$l4 = (namespace\f63(1220056, $l4));
if (((($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) <= namespace\__s32(4294967295)))) { goto B1013; }
namespace\__storeI328($l0 + 2592, 0);
namespace\__storeI64($l0 + 2584, 0);
namespace\__storeI64($l0 + 2576, 0);
namespace\__storeI328($l0 + 3082, (($l4 < 7)) ? $l4 : 7);
$l9 = 1;
goto B99;
B1168:
F925::run(($l7 + 752) & 0xFFFFFFFF, $l4);
if ((((namespace\__loadI64($l7 + 752)) !== 1))) { goto B1010; }
$l8 = (namespace\__loadI64($l7 + 760));
$l20 = \unpack('e', \pack('q', $l8))[1];
if (((((int)(($l20 >= (0.0)))) === 0))) { goto B99; }
$l19 = 256.0;
if (((((int)(($l20 < (256.0)))) === 0))) { goto B1012; }
$l19 = $l20;
goto B1011;
B1167:
namespace\f968(($l7 + 4832) & 0xFFFFFFFF, $l4);
$l20 = 0.0;
$l4 = 0;
$l16 = 0;
$l63 = (namespace\__loadI64($l7 + 4848));
$l15 = (namespace\__loadI64($l7 + 4840));
$l12 = (namespace\__loadI32($l7 + 4832));
$l1 = 0;
$l19 = 0.0;
$l10 = 0;
goto B1008;
B1166:
$l9 = 0;
$l2 = (namespace\f63(1220416, $l4));
if (((($l2 >= 0x80000000 ? $l2 - 0x100000000 : $l2) < namespace\__s32(0)))) { goto B99; }
$l4 = 0;
$t1854 = $l2;
if ($t1854 === 0) { goto B998; } elseif ($t1854 === 1) { goto B999; } elseif ($t1854 === 2) { goto B1000; } elseif ($t1854 === 3) { goto B1001; } elseif ($t1854 === 4) { goto B1002; } elseif ($t1854 === 5) { goto B1003; } elseif ($t1854 === 6) { goto B1004; } elseif ($t1854 === 7) { goto B1005; } else { goto B1006; }
B1165:
$t1855 = namespace\__loadF64($l6);
$l9 = (F1065::run($l0, $l3, $t1855, $l6));
goto B99;
B1164:
F1136::run(($l7 + 5304) & 0xFFFFFFFF, $l3);
if ((((namespace\__loadI328U($l7 + 5304)) !== 1))) { goto B99; }
$l4 = (namespace\__loadI328U($l7 + 5312));
namespace\__storeF64($l0 + 2976, (namespace\__loadF64($l7 + 5320)));
namespace\__storeI328($l0 + 3073, $l4);
goto B691;
B1163:
if (((((namespace\f341(1220440, $l4)) & 1) === 0))) { goto B996; }
$t1863 = namespace\__loadI3216U($l1 + 3036);
namespace\__storeI3216($l0 + 3036, (F1061::run($l3, $t1863)));
goto B691;
B1162:
F1063::run(($l7 + 688) & 0xFFFFFFFF, $l3, $l6);
if ((((namespace\__loadI64($l7 + 688)) !== 1))) { goto B99; }
namespace\__storeI64($l0 + 2832, (namespace\__loadI64($l7 + 696)));
goto B691;
B1161:
F1064::run(($l7 + 4856) & 0xFFFFFFFF, $l3);
if ((((namespace\__loadI64($l7 + 4864)) === 0))) { goto B995; }
$t1870 = namespace\__loadI32($l0 + 1976);
$t1871 = namespace\__loadI64($l0 + 1984);
$t1872 = namespace\__loadI64($l0 + 1992);
namespace\f315($t1870, $t1871, $t1872);
namespace\__storeI64($l0 + 1992, (namespace\__loadI64($l7 + 4872)));
namespace\__storeI64($l0 + 1984, (namespace\__loadI64($l7 + 4864)));
namespace\__storeI64($l0 + 1976, (namespace\__loadI64($l7 + 4856)));
goto B691;
B1160:
$t1876 = namespace\__loadI3216U($l1 + 3036);
$l9 = (F1060::run($l0, $l3, $l6, $t1876));
goto B99;
B1159:
namespace\f968(($l7 + 9056) & 0xFFFFFFFF, $l3);
$l8 = (namespace\__loadI64($l7 + 9072));
$l4 = (namespace\__loadI32($l7 + 9056));
$l11 = (namespace\__loadI64($l7 + 9064));
if (((($l11 ^ \PHP_INT_MIN) < (3 ^ \PHP_INT_MIN)))) { goto B6832; }
$l15 = (namespace\__loadI64($l4 + 16));
namespace\__storeI64($l7 + 8472, $l15);
namespace\__storeI64($l7 + 8464, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l7 + 8456, (namespace\__loadI64($l4)));
if ((($l15 > 0))) { goto B6845; }
if ((($l15 !== -5764607523034234880))) { goto B6844; }
B6845:
namespace\f115(($l7 + 8456) & 0xFFFFFFFF);
B6844:
namespace\f179(($l7 + 8456) & 0xFFFFFFFF, 1094853, 1, 3247544739);
$l2 = ($l4 + 24) & 0xFFFFFFFF;
$t1887 = namespace\__loadI32($l2);
$l15 = (namespace\__loadI64((($l4 + 40) & 0xFFFFFFFF)));
$t1889 = $l2;
$l2 = (int)(($l15 < -6917529027641081856));
$t1890 = namespace\__loadI64((($l4 + 32) & 0xFFFFFFFF));
F88::run(($l7 + 8456) & 0xFFFFFFFF, ($l2) ? $t1889 : $t1887, ($l2) ? (((($l15 >> 56) & 255)) & 31) : $t1890, 3247544739);
namespace\f315($l4, $l11, $l8);
F1104::run(($l7 + 5304) & 0xFFFFFFFF, ($l7 + 8456) & 0xFFFFFFFF, $l6, 50.0);
if ((((namespace\__loadI64($l7 + 8472)) < 1))) { goto B6864; }
namespace\f64(($l7 + 8456) & 0xFFFFFFFF);
B6864:
namespace\__storeI64($l7 + 9152, (namespace\__loadI64($l7 + 5320)));
namespace\__storeI64($l7 + 9144, (namespace\__loadI64($l7 + 5312)));
namespace\__storeI64($l7 + 9136, (namespace\__loadI64($l7 + 5304)));
namespace\__storeI64($l7 + 8896, (namespace\__loadI64($l7 + 5328)));
namespace\__storeI64($l7 + 8904, (namespace\__loadI64($l7 + 5336)));
namespace\__storeI64($l7 + 8912, (namespace\__loadI64($l7 + 5344)));
$l4 = ($l7 + 8896) & 0xFFFFFFFF;
$l2 = ($l7 + 9136) & 0xFFFFFFFF;
goto B6831;
B6832:
namespace\f315($l4, $l11, $l8);
F1104::run(($l7 + 5304) & 0xFFFFFFFF, $l3, $l6, 50.0);
namespace\__storeI64($l7 + 8472, (namespace\__loadI64($l7 + 5320)));
namespace\__storeI64($l7 + 8464, (namespace\__loadI64($l7 + 5312)));
namespace\__storeI64($l7 + 8456, (namespace\__loadI64($l7 + 5304)));
namespace\__storeI64($l7 + 9136, (namespace\__loadI64($l7 + 5328)));
namespace\__storeI64($l7 + 9144, (namespace\__loadI64($l7 + 5336)));
namespace\__storeI64($l7 + 9152, (namespace\__loadI64($l7 + 5344)));
$l4 = ($l7 + 9136) & 0xFFFFFFFF;
$l2 = ($l7 + 8456) & 0xFFFFFFFF;
B6831:
namespace\__storeI64($l7 + 5320, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l7 + 5312, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l7 + 5304, (namespace\__loadI64($l2)));
namespace\__storeI64($l7 + 5328, (namespace\__loadI64($l4)));
namespace\__storeI64($l7 + 5336, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l7 + 5344, (namespace\__loadI64($l4 + 16)));
namespace\__copy($__bloodpdfEngineM, ($l0 + 1184) & 0xFFFFFFFF, ($l7 + 5304) & 0xFFFFFFFF, 48);
goto B691;
B1158:
if ((($l11 === 4))) { goto B992; }
goto B991;
B1157:
$t1912 = namespace\__loadI32($l0 + 3052);
$t1913 = namespace\__loadI328U($l0 + 3143);
$l8 = (F1103::run($l3, $t1912, $t1913));
if (((($l8 & 255) !== 1))) { goto B99; }
namespace\__storeI6432($l0 + 3048, (($l8 >> 8) & 72057594037927935));
goto B691;
B1156:
F1123::run(($l7 + 5304) & 0xFFFFFFFF, $l3, $l6);
if ((((namespace\__loadI328U($l7 + 5304)) !== 1))) { goto B99; }
namespace\__copy($__bloodpdfEngineM, ($l7 + 4904) & 0xFFFFFFFF, ($l7 + 5312) & 0xFFFFFFFF, 64);
namespace\__copy($__bloodpdfEngineM, ($l0 + 760) & 0xFFFFFFFF, ($l7 + 4904) & 0xFFFFFFFF, 64);
goto B691;
B1155:
if (((namespace\f66($l4, 1220656)) & 1)) { goto B982; }
goto B981;
B1154:
if (((namespace\f923($l4, 1247528)) & 1)) { goto B955; }
F925::run(($l7 + 144) & 0xFFFFFFFF, $l4);
if ((((namespace\__loadI64($l7 + 144)) !== 1))) { goto B99; }
$t1924 = namespace\__loadI64($l7 + 152);
namespace\__storeF64($l0 + 2816, (namespace\f290(\unpack('e', \pack('q', $t1924))[1], 0.0, 1.0)));
goto B691;
B1153:
namespace\f968(($l7 + 5120) & 0xFFFFFFFF, $l4);
$l4 = (namespace\__loadI32($l7 + 5120));
$l8 = (namespace\__loadI64($l7 + 5128));
if ((!namespace\__ltu64(((\is_int($v64 = $l8 + -3) ? $v64 : namespace\__add64($l8, -3))), -2))) { goto B951; }
$t1929 = namespace\__loadI64($l7 + 5136);
namespace\f315($l4, $l8, $t1929);
goto B99;
B1152:
$t1931 = (namespace\f63(1220128, $l4));
if ($t1931 === 0) { goto B949; } elseif ($t1931 === 1) { goto B950; } else { goto B99; }
B1151:
$l4 = (namespace\f63(1220104, $l4));
if ((($l11 === 12))) { goto B944; }
if ((($l11 === 19))) { goto B945; }
goto B943;
B1150:
if ((($l11 !== 7))) { goto B99; }
if (((namespace\f21($l14, 1059656, 7)))) { goto B99; }
B1149:
namespace\__storeI328($l0 + 3080, (int)(($l11 !== 4)));
goto B100;
B1148:
if (((namespace\f21($l14, 1060756, 13)))) { goto B99; }
namespace\__storeI328($l0 + 3078, 0);
goto B100;
B1147:
$t1941 = ((namespace\__loadI328U($l14)) + 4294967181) & 0xFFFFFFFF;
if ($t1941 === 0) { goto B6998; } elseif ($t1941 === 1) { goto B99; } elseif ($t1941 === 2) { goto B99; } elseif ($t1941 === 3) { goto B6999; } else { goto B99; }
B6999:
$l4 = (namespace\__loadI328U((($l14 + 9) & 0xFFFFFFFF)));
if ((($l4 === 108))) { goto B6996; }
if ((($l4 !== 114))) { goto B99; }
if ((((namespace\f21($l14, 1055766, 11)) === 0))) { goto B6997; }
goto B99;
B6998:
$l4 = (namespace\__loadI328U((($l14 + 9) & 0xFFFFFFFF)));
if ((($l4 === 108))) { goto B6995; }
if ((($l4 !== 114))) { goto B99; }
if (((namespace\f21($l14, 1055754, 11)))) { goto B99; }
B6997:
$l9 = 1;
namespace\__storeI328($l0 + 3078, 1);
goto B99;
B6996:
if (((namespace\f21($l14, 1053755, 11)))) { goto B99; }
goto B6994;
B6995:
if (((namespace\f21($l14, 1053743, 11)))) { goto B99; }
B6994:
namespace\__storeI328($l0 + 3078, 2);
goto B100;
B1146:
if (((((namespace\f341(1220560, $l4)) & 1) === 0))) { goto B99; }
if ((($l11 !== 9))) { goto B7045; }
$l4 = 1;
if ((((namespace\f21($l14, 1052330, 9)) === 0))) { goto B7044; }
if ((((namespace\f21($l14, 1055148, 9)) === 0))) { goto B7044; }
B7045:
$l4 = 0;
B7044:
namespace\__storeI328($l0 + 3066, $l4);
goto B100;
B1145:
if ((($l11 !== 4))) { goto B7064; }
if ((((namespace\f21($l14, 1058549, 4)) === 0))) { goto B7063; }
B7064:
if (((((namespace\f325($l4, 1231320)) & 1) === 0))) { goto B99; }
if ((($l11 !== 4))) { goto B7062; }
B7063:
if (((namespace\f21($l14, 1058549, 4)))) { goto B7062; }
namespace\__storeI64($l7 + 3580, 0);
namespace\__storeI32($l7 + 3576, 1098293);
namespace\__storeI64($l7 + 3588, 0);
namespace\__storeI32($l7 + 3596, 0);
goto B7061;
B7062:
$l11 = (namespace\__loadI64($l3 + 16));
namespace\__storeI64($l7 + 3592, $l11);
namespace\__storeI64($l7 + 3584, (namespace\__loadI64($l3 + 8)));
namespace\__storeI64($l7 + 3576, (namespace\__loadI64($l3)));
if ((($l11 > 0))) { goto B7093; }
if ((($l11 !== -5764607523034234880))) { goto B7061; }
B7093:
namespace\f115(($l7 + 3576) & 0xFFFFFFFF);
B7061:
$l2 = ($l0 + 1880) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 1896)) < 1))) { goto B7102; }
namespace\f64($l2);
B7102:
namespace\__storeI64($l2 + 16, (namespace\__loadI64($l7 + 3592)));
namespace\__storeI64($l2 + 8, (namespace\__loadI64($l7 + 3584)));
namespace\__storeI64($l2, (namespace\__loadI64($l7 + 3576)));
$l9 = 1;
if ((($l8 !== 4))) { goto B99; }
if (((namespace\f21($l10, 1056180, 4)))) { goto B99; }
namespace\__storeI328($l0 + 3066, (namespace\f325($l4, 1220632)) & 1);
goto B100;
B1144:
namespace\__zero24($l7 + 3672);
F1062::run(($l7 + 3648) & 0xFFFFFFFF, $l4, 44);
$l15 = (namespace\__loadI64($l7 + 3656));
$l8 = $l15;
$l10 = (namespace\__loadI32($l7 + 3648));
$l4 = $l10;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B7134; }
namespace\f65(($l7 + 2992) & 0xFFFFFFFF, $l4);
$l11 = (namespace\__loadI64($l7 + 3008));
namespace\__storeI64($l7 + 3352, $l11);
namespace\__storeI64($l7 + 3344, (namespace\__loadI64($l7 + 3000)));
namespace\__storeI64($l7 + 3336, (namespace\__loadI64($l7 + 2992)));
$l2 = (F1109::run(($l7 + 3336) & 0xFFFFFFFF)) & 255;
if ((($l11 < 1))) { goto B7149; }
namespace\f64(($l7 + 3336) & 0xFFFFFFFF);
B7149:
if ((($l2 === 16))) { goto B7154; }
namespace\__storeI328((namespace\f69(($l7 + 3672) & 0xFFFFFFFF, 1, 495802353)), $l2);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
B7154:
break;
}
$t1995 = namespace\__loadI64($l7 + 3664);
namespace\f315($l10, $l15, $t1995);
if ((((namespace\__loadI64($l7 + 3688)) === 0))) { goto B99; }
namespace\f80((namespace\__loadI6432U($l7 + 3672)));
goto B99;
B7134:
$t1999 = namespace\__loadI64($l7 + 3664);
namespace\f315($l10, $l15, $t1999);
if ((((namespace\__loadI64($l7 + 3680)) === 0))) { goto B7176; }
$l4 = ($l0 + 1856) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 1872)) === 0))) { goto B7181; }
namespace\f80((namespace\__loadI6432U($l4)));
B7181:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l7 + 3688)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l7 + 3680)));
namespace\__storeI64($l4, (namespace\__loadI64($l7 + 3672)));
goto B100;
B7176:
if ((((namespace\__loadI64($l7 + 3688)) === 0))) { goto B99; }
namespace\f80((namespace\__loadI6432U($l7 + 3672)));
goto B99;
B1143:
$t2011 = namespace\__loadI32($l0 + 3052);
F1110::run(($l7 + 3696) & 0xFFFFFFFF, $l3, $t2011, $l6);
if ((((namespace\__loadI328U($l7 + 3696)) === 0))) { goto B99; }
$l4 = ($l0 + 1832) & 0xFFFFFFFF;
$l2 = ($l7 + 3704) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 1848)) === 0))) { goto B7210; }
namespace\f80((namespace\__loadI6432U($l4)));
B7210:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l4, (namespace\__loadI64($l2)));
goto B100;
B1142:
if (((namespace\f21($l14, 1056051, 3)))) { goto B99; }
goto B1140;
B1141:
if ((((namespace\f21($l14, 1058549, 4)) === 0))) { goto B7230; }
if ((((namespace\f21($l14, 1054634, 4)) === 0))) { goto B1140; }
goto B99;
B7230:
namespace\__storeI328($l0 + 3147, 1);
goto B100;
B1140:
namespace\__storeI328($l0 + 3147, 0);
goto B100;
B1139:
$t2026 = namespace\__loadI32($l0 + 3052);
F1137::run(($l7 + 3728) & 0xFFFFFFFF, $l3, $t2026, $l6, 1);
if ((($l11 !== 4))) { goto B7248; }
if (((namespace\f21($l14, 1058549, 4)))) { goto B7248; }
$l8 = (namespace\__loadI64($l7 + 3736));
goto B7247;
B7248:
$l8 = (namespace\__loadI64($l7 + 3736));
F1062::run(($l7 + 3360) & 0xFFFFFFFF, $l3, 44);
$t2032 = namespace\__loadI32($l7 + 3360);
$l11 = (namespace\__loadI64($l7 + 3368));
$t2034 = namespace\__loadI64($l7 + 3376);
namespace\f315($t2032, $l11, $t2034);
if ((($l8 === $l11))) { goto B7247; }
if ((((namespace\__loadI64($l7 + 3744)) === 0))) { goto B99; }
namespace\f80((namespace\__loadI6432U($l7 + 3728)));
goto B99;
B7247:
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l10 = (namespace\__loadI32($l7 + 3728));
$l4 = ($l10 + 24) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
if ((($l8 === 0))) { goto B7279; }
if (((namespace\__loadI328U((($l4 + 12) & 0xFFFFFFFF))) & 1)) { goto B7285; }
if ((((namespace\__loadF64($l4)) != (0.0)))) { goto B7285; }
$l2 = ($l4 + 4294967288) & 0xFFFFFFFF;
$l4 = ($l4 + 40) & 0xFFFFFFFF;
if (((((int)(((namespace\__loadF64($l2)) < (0.0)))) === 0))) { continue 1; }
B7285:
break;
}
if ((((namespace\__loadI64($l7 + 3744)) === 0))) { goto B99; }
namespace\f80($l10);
goto B99;
B7279:
$l4 = ($l0 + 2672) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2688)) === 0))) { goto B7307; }
namespace\f80((namespace\__loadI6432U($l4)));
B7307:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l7 + 3744)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l7 + 3736)));
namespace\__storeI64($l4, (namespace\__loadI64($l7 + 3728)));
goto B100;
B1138:
if ((($l11 !== 4))) { goto B7322; }
if (((namespace\f21($l14, 1058549, 4)))) { goto B7322; }
if ((((namespace\__loadI64($l0 + 1920)) < 1))) { goto B7328; }
namespace\f64(($l0 + 1904) & 0xFFFFFFFF);
B7328:
namespace\__storeI64($l0 + 1908, 0);
namespace\__storeI32($l0 + 1904, 1098293);
namespace\__storeI64($l0 + 1916, 0);
namespace\__storeI32($l0 + 1924, 0);
$l9 = 1;
if ((((namespace\__loadI328U($l0 + 680)) !== 1))) { goto B7339; }
F131::run(($l0 + 680) & 0xFFFFFFFF);
B7339:
namespace\__storeI328($l0 + 3144, 1);
namespace\__storeI64($l0 + 3000, 4636737291354636288);
namespace\__storeI328($l0 + 680, 0);
goto B99;
B7322:
namespace\f968(($l7 + 8896) & 0xFFFFFFFF, $l3);
$l12 = ($l0 + 681) & 0xFFFFFFFF;
$l10 = ($l0 + 680) & 0xFFFFFFFF;
$l1 = ((($l7 + 5304) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l14 = ($l7 + 8463) & 0xFFFFFFFF;
$l9 = 0;
$l15 = (namespace\__loadI64($l7 + 8912));
$l16 = (namespace\__loadI64($l7 + 8904));
$l8 = $l16;
$l13 = (namespace\__loadI32($l7 + 8896));
$l2 = $l13;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B7367; }
if (($l9 & 1)) { goto B7373; }
$t2067 = namespace\__loadI32($l0 + 3052);
F1101::run(($l7 + 5304) & 0xFFFFFFFF, $l2, $t2067, $l6);
if (((namespace\__loadI328U($l7 + 5304)))) { goto B7378; }
$l9 = 0;
goto B7372;
B7378:
namespace\__copy($__bloodpdfEngineM, $l14, $l1, 72);
if ((((namespace\__loadI328U($l10)) !== 1))) { goto B7386; }
F131::run($l10);
B7386:
$l9 = 1;
namespace\__storeI328($l10, 1);
namespace\__copy($__bloodpdfEngineM, $l12, ($l7 + 8456) & 0xFFFFFFFF, 79);
goto B7372;
B7373:
$l11 = (namespace\__loadI64((($l2 + 16) & 0xFFFFFFFF)));
$t2073 = namespace\__loadI64((($l2 + 8) & 0xFFFFFFFF));
$l9 = (int)(($l11 < -6917529027641081856));
$l11 = namespace\__add64((($l9) ? (((($l11 >> 56) & 255)) & 31) : $t2073), -1);
if ((((3 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B7366; }
$t2075 = ($l11 & 0xFFFFFFFF);
if ($t2075 === 0) { goto B7405; } elseif ($t2075 === 1) { goto B7366; } elseif ($t2075 === 2) { goto B7366; } elseif ($t2075 === 3) { goto B7406; } else { goto B7405; }
B7406:
$t2076 = namespace\__loadI32($l2);
if ((((namespace\f21(($l9) ? $l2 : $t2076, 1056012, 4)) === 0))) { goto B7404; }
goto B7366;
B7405:
$t2079 = namespace\__loadI32($l2);
if ((((namespace\__loadI328U((($l9) ? $l2 : $t2079))) !== 47))) { goto B7366; }
B7404:
$l9 = 1;
B7372:
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l2 = ($l2 + 24) & 0xFFFFFFFF;
continue 1;
}
B7367:
namespace\f315($l13, $l16, $l15);
$l2 = 1;
if (($l9 & 1)) { goto B7365; }
if (((namespace\f325($l4, 1225520)) & 1)) { goto B7432; }
$l9 = 0;
if (((((namespace\f325($l4, 1236256)) & 1) === 0))) { goto B99; }
B7432:
if ((((namespace\__loadI328U($l10)) !== 1))) { goto B7441; }
F131::run($l10);
B7441:
namespace\__storeI328($l10, 0);
namespace\__storeI64($l7 + 8456, (namespace\__loadI64($l3)));
namespace\__storeI64($l7 + 8464, (namespace\__loadI64($l3 + 8)));
$l8 = (namespace\__loadI64($l3 + 16));
namespace\__storeI64($l7 + 8472, $l8);
if ((($l8 > 0))) { goto B7456; }
if ((($l8 !== -5764607523034234880))) { goto B7455; }
B7456:
namespace\f115(($l7 + 8456) & 0xFFFFFFFF);
B7455:
$l4 = ($l0 + 1904) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 1920)) < 1))) { goto B7465; }
namespace\f64($l4);
B7465:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l7 + 8472)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l7 + 8464)));
namespace\__storeI64($l4, (namespace\__loadI64($l7 + 8456)));
goto B1137;
B7366:
namespace\f65(($l7 + 2944) & 0xFFFFFFFF, $l2);
$l63 = (namespace\__loadI64($l7 + 2944));
$l11 = (namespace\__loadI64($l7 + 2952));
$l8 = (namespace\__loadI64($l7 + 2960));
namespace\f315($l13, $l16, $l15);
namespace\__storeI64($l7 + 8472, $l8);
namespace\__storeI64($l7 + 8464, $l11);
namespace\__storeI64($l7 + 8456, $l63);
if (((namespace\f923(($l7 + 8456) & 0xFFFFFFFF, 1247528)) & 1)) { goto B7491; }
F925::run(($l7 + 2928) & 0xFFFFFFFF, ($l7 + 8456) & 0xFFFFFFFF);
$l11 = (namespace\__loadI64($l7 + 2936));
$l8 = (namespace\__loadI64($l7 + 2928));
if ((((namespace\__loadI64($l7 + 8472)) < 1))) { goto B7500; }
namespace\f64(($l7 + 8456) & 0xFFFFFFFF);
B7500:
if ((($l8 === 1))) { goto B7490; }
$l2 = 1;
goto B7365;
B7491:
$l8 = (($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l11;
$l11 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
if (((($l8 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B1136; }
namespace\f67(($l7 + 2904) & 0xFFFFFFFF, ($l7 + 8456) & 0xFFFFFFFF, 0, $l11);
$l8 = (namespace\__loadI64($l7 + 2920));
namespace\__storeI64($l7 + 9152, $l8);
namespace\__storeI64($l7 + 9144, (namespace\__loadI64($l7 + 2912)));
namespace\__storeI64($l7 + 9136, (namespace\__loadI64($l7 + 2904)));
if ((((namespace\__loadI64($l7 + 8472)) < 1))) { goto B7523; }
namespace\f64(($l7 + 8456) & 0xFFFFFFFF);
B7523:
F925::run(($l7 + 2888) & 0xFFFFFFFF, ($l7 + 9136) & 0xFFFFFFFF);
$l15 = (namespace\__loadI64($l7 + 2896));
$l11 = (namespace\__loadI64($l7 + 2888));
if ((($l8 < 1))) { goto B7534; }
namespace\f64(($l7 + 9136) & 0xFFFFFFFF);
B7534:
$l2 = 1;
if ((($l11 !== 1))) { goto B7365; }
$l20 = (namespace\f290(\unpack('e', \pack('q', $l15))[1], 0.0, 100.0));
goto B7364;
B7490:
$l20 = 0.0;
$l2 = 0;
$l19 = \unpack('e', \pack('q', $l11))[1];
if (((((int)(($l19 >= (0.0)))) === 0))) { goto B7364; }
$l20 = 0.0;
if ((($l19 == (0.0)))) { goto B7364; }
$l20 = $l19;
goto B7364;
B7365:
$l20 = 100.0;
B7364:
$l8 = (namespace\__loadI64($l3 + 16));
namespace\__storeI64($l7 + 9072, $l8);
namespace\__storeI64($l7 + 9064, (namespace\__loadI64($l3 + 8)));
namespace\__storeI64($l7 + 9056, (namespace\__loadI64($l3)));
if ((($l8 > 0))) { goto B7567; }
if ((($l8 !== -5764607523034234880))) { goto B7566; }
B7567:
namespace\f115(($l7 + 9056) & 0xFFFFFFFF);
B7566:
$l4 = ($l0 + 1904) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 1920)) < 1))) { goto B7576; }
namespace\f64($l4);
B7576:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l7 + 9072)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l7 + 9064)));
namespace\__storeI64($l4, (namespace\__loadI64($l7 + 9056)));
namespace\__storeI328($l0 + 3144, $l2);
namespace\__storeF64($l0 + 3000, $l20);
B1137:
$l9 = 1;
goto B99;
B1136:
namespace\f45(1210956568, 86);
namespace\__trap();
B1135:
if (((namespace\f21($l14, 1053027, 12)))) { goto B1133; }
$l4 = 1;
goto B1132;
B1134:
if (((namespace\f21($l14, 1056127, 6)))) { goto B1133; }
$l4 = 0;
goto B1132;
B1133:
$l4 = 3;
B1132:
namespace\__storeI328($l0 + 3127, $l4);
goto B100;
B1131:
namespace\__storeI328($l0 + 3142, 1);
goto B100;
B1130:
namespace\__storeI328($l0 + 3142, 0);
goto B100;
B1129:
F911::run($l4, $l8, $l15);
$l8 = (\is_int($v64 = $l11 + -4) ? $v64 : namespace\__add64($l11, -4));
if ((((2 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B99; }
$t2137 = ($l8 & 0xFFFFFFFF);
if ($t2137 === 0) { goto B7625; } elseif ($t2137 === 1) { goto B99; } elseif ($t2137 === 2) { goto B7626; } else { goto B7625; }
B7626:
if (((namespace\f21($l14, 1056127, 6)))) { goto B99; }
goto B7624;
B7625:
if (((namespace\f21($l14, 1058549, 4)))) { goto B99; }
B7624:
$t2142 = namespace\__loadI32($l0 + 2624);
$t2143 = namespace\__loadI64($l0 + 2632);
$t2144 = namespace\__loadI64($l0 + 2640);
F911::run($t2142, $t2143, $t2144);
namespace\__zero24($l0 + 2624);
goto B100;
B1128:
if ((($l11 !== 4))) { goto B7648; }
if (((namespace\f21($l14, 1058549, 4)))) { goto B7648; }
namespace\__storeI328($l0 + 3149, 0);
goto B100;
B7648:
$l8 = (F1066::run($l4));
if (((($l8 & 255) !== 1))) { goto B99; }
$l8 = (($l8 >> 32) & 4294967295);
if ((((((($l8 & 0xFFFFFFFF)) + 4294967295) & 0xFFFFFFFF) > 63))) { goto B99; }
namespace\__storeI648($l0 + 3149, $l8);
goto B100;
B1127:
namespace\__storeI328($l0 + 3141, 2);
goto B100;
B1126:
namespace\__storeI328($l0 + 3141, 1);
goto B100;
B1125:
namespace\__storeI328($l0 + 3141, 0);
goto B100;
B1124:
namespace\__storeI328($l0 + 3140, 2);
goto B100;
B1123:
namespace\__storeI328($l0 + 3140, 1);
goto B100;
B1122:
namespace\__storeI328($l0 + 3140, 0);
goto B100;
B1121:
$l2 = (namespace\__loadI32($l7 + 3784));
if ((($l11 !== 1))) { goto B7687; }
$l8 = (namespace\__loadI64($l2 + 16));
$t2154 = namespace\__loadI64($l2 + 8);
$l4 = (int)(($l8 < -6917529027641081856));
if ((((($l4) ? (((($l8 >> 56) & 255)) & 31) : $t2154) !== 4))) { goto B7687; }
$t2156 = namespace\__loadI32($l2);
if (((namespace\f21(($l4) ? $l2 : $t2156, 1058549, 4)))) { goto B7687; }
$t2159 = namespace\__loadI64($l7 + 3800);
namespace\f315($l2, 1, $t2159);
namespace\__storeI3216($l0 + 3071, 0);
goto B100;
B7687:
$l9 = 0;
$l8 = 0;
$l15 = (namespace\__loadI64($l7 + 3800));
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l4 = ($l2 + (namespace\__mul32((($l8 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === $l8))) { goto B7718; }
$t2163 = (namespace\f63(1220392, $l4));
if ($t2163 === 0) { goto B7717; } elseif ($t2163 === 1) { goto B7717; } elseif ($t2163 === 2) { goto B7714; } elseif ($t2163 === 3) { goto B7716; } elseif ($t2163 === 4) { goto B7723; } elseif ($t2163 === 5) { goto B7723; } elseif ($t2163 === 6) { goto B7723; } else { goto B7715; }
B7723:
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
B7718:
namespace\f315($l2, $l11, $l15);
namespace\__storeI328($l0 + 3072, $l9 & 1);
namespace\__storeI328($l0 + 3071, $l10 & 1);
goto B100;
B7717:
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l9 = 1;
goto B7713;
B7716:
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l9 = 1;
continue 1;
B7715:
namespace\f315($l2, $l11, $l15);
goto B103;
B7714:
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
B7713:
$l10 = 1;
continue 1;
}
B1120:
if ((($l11 !== 4))) { goto B7755; }
if (((namespace\f21($l14, 1054634, 4)))) { goto B7755; }
namespace\__storeI3216($l0 + 3069, 0);
goto B100;
B7755:
F1062::run(($l7 + 3832) & 0xFFFFFFFF, $l4, 44);
$l11 = 0;
$l10 = (namespace\__loadI32($l7 + 3832));
$l16 = (namespace\__loadI64($l7 + 3840));
if ((($l16 !== 0))) { goto B7768; }
$t2170 = namespace\__loadI64($l7 + 3848);
namespace\f315($l10, 0, $t2170);
goto B99;
B7768:
$l12 = 0;
$l63 = (namespace\__loadI64($l7 + 3848));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l4 = ($l10 + (namespace\__mul32((($l11 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l2 = $l12;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l16 === $l11))) { goto B7789; }
namespace\f65(($l7 + 2864) & 0xFFFFFFFF, $l4);
$l8 = (namespace\__loadI64($l7 + 2880));
namespace\__storeI64($l7 + 3824, $l8);
$l15 = (namespace\__loadI64($l7 + 2872));
namespace\__storeI64($l7 + 3816, $l15);
namespace\__storeI64($l7 + 3808, (namespace\__loadI64($l7 + 2864)));
if (((((int)((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l15) === 0))) === 0))) { goto B7801; }
if ((($l8 < 1))) { goto B7804; }
namespace\f64(($l7 + 3808) & 0xFFFFFFFF);
B7804:
namespace\f315($l10, $l16, $l63);
goto B103;
B7801:
if (((namespace\f341(1220320, ($l7 + 3808) & 0xFFFFFFFF)) & 1)) { goto B7788; }
$l9 = (namespace\f341(1220152, ($l7 + 3808) & 0xFFFFFFFF));
if ((($l8 >= 1))) { goto B7787; }
goto B7786;
B7789:
namespace\f315($l10, $l16, $l63);
namespace\__storeI328($l0 + 3070, $l12 & 1);
namespace\__storeI328($l0 + 3069, $l2 & 1);
goto B100;
B7788:
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
$l12 = 1;
if ((($l8 < 1))) { continue 2; }
namespace\f64(($l7 + 3808) & 0xFFFFFFFF);
continue 2;
B7787:
namespace\f64(($l7 + 3808) & 0xFFFFFFFF);
B7786:
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
$l2 = $l9 | $l2;
continue 1;
}
break;
}
B1119:
namespace\f80((namespace\__loadI6432U($l4)));
B1118:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l4, (namespace\__loadI64($l2)));
goto B100;
B1117:
$l12 = 1;
$l3 = 0;
$l8 = 0;
$l15 = (namespace\__loadI64($l7 + 3904));
$l2 = 0;
$l20 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l4 = ($l1 + (namespace\__mul32((($l8 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === $l8))) { goto B7866; }
$l9 = (F1102::run($l4)) & 255;
if ((($l9 === 3))) { goto B7865; }
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
$l10 = $l2 & 1;
$l2 = 1;
$l12 = $l9;
if ((($l10 === 0))) { continue 1; }
goto B7864;
}
B7866:
namespace\f315($l1, $l11, $l15);
if ((((($l2 | $l3) & 1) === 0))) { goto B104; }
namespace\__storeI328($l0 + 3067, $l12);
namespace\__storeF64($l0 + 2824, $l20);
goto B100;
B7865:
F1117::run(($l7 + 2848) & 0xFFFFFFFF, $l4, $l6);
if ((((namespace\__loadI64($l7 + 2848)) !== 1))) { goto B7864; }
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$t2195 = namespace\__loadI64($l7 + 2856);
$l20 = \unpack('e', \pack('q', $t2195))[1];
$l4 = $l3 | ((int)(($l20 < (0.0))));
$l3 = 1;
if (((($l4 & 1) === 0))) { continue 1; }
B7864:
break;
}
namespace\f315($l1, $l11, $l15);
goto B103;
B1116:
$t2197 = namespace\__loadI64($l7 + 9152);
namespace\f315($l4, $l8, $t2197);
goto B99;
B1115:
if ((($l11 !== 4))) { goto B7913; }
if (((namespace\f21($l14, 1054634, 4)))) { goto B7913; }
namespace\__storeI32($l0 + 3039, 0);
namespace\__storeI328($l0 + 3038, 0);
goto B100;
B7913:
$t2201 = namespace\__loadI32($l0 + 3052);
$l8 = (F1135::run($l3, $t2201));
if (((($l8 & 255) !== 1))) { goto B99; }
namespace\__storeI328($l0 + 3038, 1);
namespace\__storeI6432($l0 + 3039, (($l8 >> 8) & 72057594037927935));
goto B100;
B1114:
if ((($l11 !== 4))) { goto B7932; }
if (((namespace\f21($l14, 1058549, 4)))) { goto B7932; }
if ((((namespace\__loadI64($l0 + 2040)) < 1))) { goto B7938; }
namespace\f64(($l0 + 2024) & 0xFFFFFFFF);
B7938:
namespace\__storeI64($l0 + 2028, 0);
namespace\__storeI32($l0 + 2024, 1098293);
namespace\__storeI64($l0 + 2036, 0);
namespace\__storeI32($l0 + 2044, 0);
goto B100;
B7932:
F1095::run(($l7 + 2520) & 0xFFFFFFFF, $l3, 0);
$l8 = (namespace\__loadI64($l7 + 2536));
namespace\__storeI64($l7 + 3928, $l8);
$l11 = (namespace\__loadI64($l7 + 2528));
namespace\__storeI64($l7 + 3920, $l11);
namespace\__storeI64($l7 + 3912, (namespace\__loadI64($l7 + 2520)));
if (((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l11) === 0))) { goto B7959; }
$l4 = ($l0 + 2024) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2040)) < 1))) { goto B7963; }
namespace\f64($l4);
B7963:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l7 + 3928)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l7 + 3920)));
namespace\__storeI64($l4, (namespace\__loadI64($l7 + 3912)));
goto B100;
B7959:
if ((($l8 < 1))) { goto B104; }
namespace\f64(($l7 + 3912) & 0xFFFFFFFF);
goto B103;
B1113:
namespace\__storeI328($l0 + 3138, 0);
goto B100;
B1112:
namespace\__storeI328($l0 + 3138, 1);
goto B100;
B1111:
if ((($l11 !== 4))) { goto B7988; }
if (((namespace\f21($l14, 1058549, 4)))) { goto B7988; }
namespace\__storeI328($l0 + 3136, 0);
namespace\__storeI32($l0 + 3032, 0);
goto B100;
B7988:
F925::run(($l7 + 2504) & 0xFFFFFFFF, $l4);
if ((((namespace\__loadI64($l7 + 2504)) !== 1))) { goto B99; }
$l20 = (namespace\__loadF64($l7 + 2512));
if (((((int)(($l20 >= (1.0)))) === 0))) { goto B99; }
if ((((\floor($l20)) != $l20))) { goto B99; }
namespace\__storeI328($l0 + 3136, (int)(($l12 === 169)));
namespace\__storeI32($l0 + 3032, namespace\__sat_u32($l20));
goto B100;
B1110:
$l9 = 0;
$l8 = 0;
$l16 = (namespace\__loadI64($l7 + 3952));
$l12 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l4 = namespace\__mul32((($l8 & 0xFFFFFFFF)), 24);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l15 === $l8))) { goto B8020; }
$l2 = ($l10 + $l4) & 0xFFFFFFFF;
if (((namespace\f341(1220368, $l2)) & 1)) { goto B8025; }
namespace\f315($l10, $l15, $l16);
goto B103;
B8025:
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
$l11 = (namespace\__loadI64((($l2 + 16) & 0xFFFFFFFF)));
$t2232 = namespace\__loadI64((($l2 + 8) & 0xFFFFFFFF));
$l2 = (int)(($l11 < -6917529027641081856));
$l11 = namespace\__add64((($l2) ? (((($l11 >> 56) & 255)) & 31) : $t2232), -4);
if ((((1 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { continue 1; }
break;
}
$l4 = ((($l10 + $l4) & 0xFFFFFFFF) + 4294967272) & 0xFFFFFFFF;
$t2234 = ($l11 & 0xFFFFFFFF);
if ($t2234 === 0) { goto B8045; } elseif ($t2234 === 1) { goto B8046; } else { goto B8045; }
B8046:
$t2235 = namespace\__loadI32($l4);
$l12 = ((int)(((namespace\f21(($l2) ? $l4 : $t2235, 1051830, 5)) === 0))) | $l12;
continue 1;
B8045:
$t2237 = namespace\__loadI32($l4);
$l9 = ((int)(((namespace\f21(($l2) ? $l4 : $t2237, 1056190, 4)) === 0))) | $l9;
continue 1;
B8020:
break;
}
namespace\f315($l10, $l15, $l16);
namespace\__storeI328($l0 + 3143, ($l9 & ($l12 ^ 4294967295)) & 1);
goto B100;
B1109:
namespace\f65(($l7 + 2480) & 0xFFFFFFFF, $l4);
$l16 = (namespace\__loadI64($l7 + 2496));
namespace\__storeI64($l7 + 4048, $l16);
namespace\__storeI64($l7 + 4040, (namespace\__loadI64($l7 + 2488)));
namespace\__storeI64($l7 + 4032, (namespace\__loadI64($l7 + 2480)));
F284::run(($l7 + 2456) & 0xFFFFFFFF, ($l7 + 4032) & 0xFFFFFFFF);
$l11 = (namespace\__loadI64($l7 + 2472));
namespace\__storeI64($l7 + 4024, $l11);
$l15 = (namespace\__loadI64($l7 + 2464));
namespace\__storeI64($l7 + 4016, $l15);
namespace\__storeI32($l7 + 4012, (namespace\__loadI32($l7 + 2460)));
$l9 = (namespace\__loadI32($l7 + 2456));
namespace\__storeI32($l7 + 4008, $l9);
$l2 = 0;
$l10 = (int)(($l11 < -6917529027641081856));
if ((((($l10) ? (((($l11 >> 56) & 255)) & 31) : $l15) !== 4))) { goto B8087; }
$l2 = (int)(((namespace\f21(($l10) ? (($l7 + 4008) & 0xFFFFFFFF) : $l9, 1058549, 4)) === 0));
B8087:
if ((($l11 < 1))) { goto B8094; }
namespace\f64(($l7 + 4008) & 0xFFFFFFFF);
B8094:
if ((($l2 === 0))) { goto B8100; }
if ((($l16 < 1))) { goto B8103; }
namespace\f64(($l7 + 4032) & 0xFFFFFFFF);
B8103:
namespace\__storeI64($l7 + 3988, 0);
namespace\__storeI32($l7 + 3984, 1098293);
namespace\__storeI64($l7 + 3996, 0);
namespace\__storeI32($l7 + 4004, 0);
goto B8099;
B8100:
namespace\__storeI64($l7 + 4000, (namespace\__loadI64($l7 + 4048)));
namespace\__storeI64($l7 + 3992, (namespace\__loadI64($l7 + 4040)));
namespace\__storeI64($l7 + 3984, (namespace\__loadI64($l7 + 4032)));
B8099:
if ((($l8 !== 2))) { goto B8122; }
namespace\f65(($l7 + 2432) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l7 + 2448));
namespace\__storeI64($l7 + 3400, $l8);
namespace\__storeI64($l7 + 3392, (namespace\__loadI64($l7 + 2440)));
namespace\__storeI64($l7 + 3384, (namespace\__loadI64($l7 + 2432)));
$t2258 = namespace\__loadI64($l7 + 4072);
namespace\f315($l4, 2, $t2258);
F284::run(($l7 + 2408) & 0xFFFFFFFF, ($l7 + 3384) & 0xFFFFFFFF);
$l11 = (namespace\__loadI64($l7 + 2424));
namespace\__storeI64($l7 + 3976, $l11);
namespace\__storeI64($l7 + 3968, (namespace\__loadI64($l7 + 2416)));
namespace\__storeI64($l7 + 3960, (namespace\__loadI64($l7 + 2408)));
if ((($l8 < 1))) { goto B8143; }
namespace\f64(($l7 + 3384) & 0xFFFFFFFF);
B8143:
$l2 = (namespace\f63(1220488, ($l7 + 3960) & 0xFFFFFFFF));
if ((($l11 < 1))) { goto B8150; }
namespace\f64(($l7 + 3960) & 0xFFFFFFFF);
B8150:
if ((($l2 < 3))) { goto B8121; }
if ((((namespace\__loadI64($l7 + 4000)) >= 1))) { goto B689; }
goto B104;
B8122:
$t2268 = namespace\__loadI64($l7 + 4072);
namespace\f315($l4, 1, $t2268);
$l2 = 0;
B8121:
$l4 = ($l0 + 2504) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2520)) < 1))) { goto B8167; }
namespace\f64($l4);
B8167:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l7 + 4000)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l7 + 3992)));
namespace\__storeI64($l4, (namespace\__loadI64($l7 + 3984)));
namespace\__storeI328($l0 + 3132, $l2);
goto B100;
B1108:
if (((namespace\f21($l14, 1058549, 4)))) { goto B1107; }
if ((((namespace\__loadI64($l0 + 2520)) < 1))) { goto B8185; }
namespace\f64(($l0 + 2504) & 0xFFFFFFFF);
B8185:
namespace\__storeI64($l0 + 2508, 0);
namespace\__storeI32($l0 + 2504, 1098293);
namespace\__storeI64($l0 + 2516, 0);
namespace\__storeI32($l0 + 2524, 0);
goto B100;
B1107:
namespace\f65(($l7 + 2384) & 0xFFFFFFFF, $l3);
$l8 = (namespace\__loadI64($l7 + 2400));
namespace\__storeI64($l7 + 4096, $l8);
$l11 = (namespace\__loadI64($l7 + 2392));
namespace\__storeI64($l7 + 4088, $l11);
namespace\__storeI64($l7 + 4080, (namespace\__loadI64($l7 + 2384)));
if (((((int)((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l11) === 0))) === 0))) { goto B8206; }
if ((($l8 < 1))) { goto B99; }
namespace\f64(($l7 + 4080) & 0xFFFFFFFF);
goto B99;
B8206:
$l4 = ($l0 + 2504) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2520)) < 1))) { goto B8215; }
namespace\f64($l4);
B8215:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l7 + 4096)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l7 + 4088)));
namespace\__storeI64($l4, (namespace\__loadI64($l7 + 4080)));
goto B100;
B1106:
namespace\__storeI328($l0 + 3132, 2);
goto B100;
B1105:
namespace\__storeI328($l0 + 3132, 1);
goto B100;
B1104:
namespace\__storeI328($l0 + 3132, 0);
goto B100;
B1103:
if ((($l11 !== 4))) { goto B8239; }
if ((((namespace\f21($l14, 1058549, 4)) === 0))) { goto B8238; }
if (((namespace\f21($l14, 1054634, 4)))) { goto B8239; }
namespace\__storeI328($l0 + 3131, 0);
$t2293 = namespace\__loadI32($l0 + 2480);
$t2294 = namespace\__loadI64($l0 + 2488);
$t2295 = namespace\__loadI64($l0 + 2496);
namespace\f315($t2293, $t2294, $t2295);
namespace\__zero24($l0 + 2480);
goto B100;
B8239:
F1108::run(($l7 + 4128) & 0xFFFFFFFF, $l3);
$l16 = (namespace\__loadI64($l7 + 4144));
$l15 = (namespace\__loadI64($l7 + 4136));
$l10 = (namespace\__loadI32($l7 + 4128));
if (((namespace\__loadI328U($l7 + 4152)))) { goto B8265; }
F911::run($l10, $l15, $l16);
goto B99;
B8265:
namespace\__zero24($l7 + 4104);
$l8 = $l15;
$l4 = $l10;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B8281; }
if (((namespace\__loadI328U($l4)))) { goto B8284; }
$l11 = (namespace\__loadI64((($l4 + 24) & 0xFFFFFFFF)));
namespace\__storeI64($l7 + 3032, $l11);
namespace\__storeI64($l7 + 3024, (namespace\__loadI64((($l4 + 16) & 0xFFFFFFFF))));
namespace\__storeI64($l7 + 3016, (namespace\__loadI64((($l4 + 8) & 0xFFFFFFFF))));
if ((($l11 > 0))) { goto B8280; }
if ((($l11 === -5764607523034234880))) { goto B8280; }
goto B8279;
B8284:
F911::run($l10, $l15, $l16);
$t2309 = namespace\__loadI32($l7 + 4104);
$t2310 = namespace\__loadI64($l7 + 4112);
$t2311 = namespace\__loadI64($l7 + 4120);
namespace\f315($t2309, $t2310, $t2311);
goto B99;
B8281:
F911::run($l10, $l15, $l16);
$l8 = (namespace\__loadI64($l7 + 4112));
if ((((1 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B8309; }
$t2314 = namespace\__loadI32($l7 + 4104);
$t2315 = namespace\__loadI64($l7 + 4120);
namespace\f315($t2314, $l8, $t2315);
goto B99;
B8309:
if (((($l8 & 1) === 0))) { goto B8319; }
$t2317 = namespace\__loadI32($l7 + 4104);
$t2318 = namespace\__loadI64($l7 + 4120);
namespace\f315($t2317, $l8, $t2318);
goto B99;
B8319:
namespace\__storeI328($l0 + 3131, 0);
$t2319 = namespace\__loadI32($l0 + 2480);
$t2320 = namespace\__loadI64($l0 + 2488);
$t2321 = namespace\__loadI64($l0 + 2496);
namespace\f315($t2319, $t2320, $t2321);
namespace\__storeI64($l0 + 2496, (namespace\__loadI64($l7 + 4120)));
namespace\__storeI64($l0 + 2488, (namespace\__loadI64($l7 + 4112)));
namespace\__storeI64($l0 + 2480, (namespace\__loadI64($l7 + 4104)));
goto B100;
B8280:
namespace\f115(($l7 + 3016) & 0xFFFFFFFF);
B8279:
$l2 = (namespace\f69(($l7 + 4104) & 0xFFFFFFFF, 24, 495802353));
namespace\__storeI64($l2 + 16, (namespace\__loadI64($l7 + 3032)));
namespace\__storeI64($l2 + 8, (namespace\__loadI64($l7 + 3024)));
namespace\__storeI64($l2, (namespace\__loadI64($l7 + 3016)));
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l4 = ($l4 + 112) & 0xFFFFFFFF;
continue 1;
}
B8238:
namespace\__storeI328($l0 + 3131, 1);
$t2329 = namespace\__loadI32($l0 + 2480);
$t2330 = namespace\__loadI64($l0 + 2488);
$t2331 = namespace\__loadI64($l0 + 2496);
namespace\f315($t2329, $t2330, $t2331);
namespace\__zero24($l0 + 2480);
goto B100;
B1102:
namespace\__storeI328($l0 + 3120, 1);
goto B100;
B1101:
namespace\__storeI328($l0 + 3120, 0);
goto B100;
B1100:
namespace\__storeI328($l0 + 3119, 1);
goto B100;
B1099:
namespace\__storeI328($l0 + 3119, 0);
goto B100;
B1098:
namespace\__storeI328($l0 + 3135, 1);
goto B100;
B1097:
namespace\__storeI328($l0 + 3135, 0);
goto B100;
B1096:
namespace\__storeI328($l0 + 3105, 1);
goto B100;
B1095:
namespace\__storeI328($l0 + 3105, 0);
goto B100;
B1094:
$l2 = (F1124::run($l4)) & 255;
if ((($l2 === 10))) { goto B8393; }
if ((((1 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B8391; }
goto B8392;
B8393:
$t2335 = namespace\__loadI64($l7 + 4200);
namespace\f315($l4, $l8, $t2335);
goto B99;
B8392:
$l11 = (namespace\__loadI64($l4 + 16));
namespace\__storeI64($l7 + 3616, $l11);
namespace\__storeI64($l7 + 3608, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l7 + 3600, (namespace\__loadI64($l4)));
if ((($l11 > 0))) { goto B8390; }
if ((($l11 !== -5764607523034234880))) { goto B8389; }
goto B8390;
B8391:
$l11 = (namespace\__loadI64((($l4 + 40) & 0xFFFFFFFF)));
namespace\__storeI64($l7 + 3616, $l11);
namespace\__storeI64($l7 + 3608, (namespace\__loadI64((($l4 + 32) & 0xFFFFFFFF))));
namespace\__storeI64($l7 + 3600, (namespace\__loadI64((($l4 + 24) & 0xFFFFFFFF))));
if ((($l11 > 0))) { goto B8390; }
if ((($l11 !== -5764607523034234880))) { goto B8389; }
B8390:
namespace\f115(($l7 + 3600) & 0xFFFFFFFF);
B8389:
namespace\__storeI64($l7 + 4176, (namespace\__loadI64($l7 + 3616)));
namespace\__storeI64($l7 + 4168, (namespace\__loadI64($l7 + 3608)));
namespace\__storeI64($l7 + 4160, (namespace\__loadI64($l7 + 3600)));
$l10 = (F61::run(($l7 + 4160) & 0xFFFFFFFF)) & 255;
if ((((namespace\__loadI64($l7 + 4176)) < 1))) { goto B8441; }
namespace\f64(($l7 + 4160) & 0xFFFFFFFF);
B8441:
$t2352 = namespace\__loadI64($l7 + 4200);
namespace\f315($l4, $l8, $t2352);
if ((($l10 === 12))) { goto B99; }
namespace\__storeI328($l0 + 3096, $l10);
namespace\__storeI328($l0 + 3114, $l2);
goto B100;
B1093:
if ((((namespace\__loadI32($l14)) === 1701736302))) { goto B1090; }
goto B1087;
B1092:
$t2356 = namespace\__loadI6432U((($l14 + 2) & 0xFFFFFFFF));
$t2357 = namespace\__loadI6432U($l14);
if ((((($t2356 << (32 & 63)) | $t2357) !== 7809643567067066222))) { goto B1087; }
goto B1088;
B1091:
if (((namespace\f21($l14, 1053247, 19)))) { goto B1087; }
B1090:
$l9 = 1;
namespace\__storeI328($l0 + 3126, 1);
goto B99;
B1089:
if (((namespace\f21($l14, 1053250, 16)))) { goto B1087; }
B1088:
namespace\__storeI328($l0 + 3126, 0);
goto B100;
B1087:
namespace\__storeI328($l0 + 3126, 2);
goto B100;
B1086:
F1138::run(($l7 + 5304) & 0xFFFFFFFF, $l3, $l6);
namespace\__storeI64($l7 + 3064, (namespace\__loadI64($l7 + 5305)));
namespace\__storeI64($l7 + 3072, (namespace\__loadI64($l7 + 5313)));
namespace\__storeI64($l7 + 3080, (namespace\__loadI64($l7 + 5321)));
namespace\__storeI64($l7 + 3087, (namespace\__loadI64($l7 + 5328)));
namespace\__storeI64($l7 + 3040, (namespace\__loadI64($l7 + 5336)));
namespace\__storeI64($l7 + 3048, (namespace\__loadI64($l7 + 5344)));
namespace\__storeI64($l7 + 3056, (namespace\__loadI64($l7 + 5352)));
if ((((namespace\__loadI328U($l7 + 5304)) !== 1))) { goto B691; }
$l2 = (($l7 + 3064) & 0xFFFFFFFF) | 7;
$l9 = $l5 & (((int)(($l12 === 151))) | (((int)(($l12 === 146))) | ((int)(($l12 === 148)))));
$l4 = ($l9) ? $l2 : (($l7 + 3040) & 0xFFFFFFFF);
$l2 = ($l9) ? (($l7 + 3040) & 0xFFFFFFFF) : $l2;
$t2372 = ($l12 + 4294967150) & 0xFFFFFFFF;
if ($t2372 === 0) { goto B8511; } elseif ($t2372 === 1) { goto B8510; } elseif ($t2372 === 2) { goto B8509; } elseif ($t2372 === 3) { goto B8508; } elseif ($t2372 === 4) { goto B8506; } elseif ($t2372 === 5) { goto B8507; } else { goto B8506; }
B8511:
namespace\__storeI64($l0 + 1704, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l0 + 1696, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l0 + 1688, (namespace\__loadI64($l2)));
namespace\__storeI64($l0 + 1640, (namespace\__loadI64($l4)));
namespace\__storeI64($l0 + 1648, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l0 + 1656, (namespace\__loadI64($l4 + 16)));
goto B100;
B8510:
namespace\__storeI64($l0 + 1632, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l0 + 1624, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l0 + 1616, (namespace\__loadI64($l2)));
namespace\__storeI64($l0 + 1664, (namespace\__loadI64($l4)));
namespace\__storeI64($l0 + 1672, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l0 + 1680, (namespace\__loadI64($l4 + 16)));
goto B100;
B8509:
namespace\__storeI64($l0 + 1800, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l0 + 1792, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l0 + 1784, (namespace\__loadI64($l2)));
namespace\__storeI64($l0 + 1736, (namespace\__loadI64($l4)));
namespace\__storeI64($l0 + 1744, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l0 + 1752, (namespace\__loadI64($l4 + 16)));
goto B100;
B8508:
namespace\__storeI64($l0 + 1728, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l0 + 1720, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l0 + 1712, (namespace\__loadI64($l2)));
namespace\__storeI64($l0 + 1760, (namespace\__loadI64($l4)));
namespace\__storeI64($l0 + 1768, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l0 + 1776, (namespace\__loadI64($l4 + 16)));
goto B100;
B8507:
namespace\__storeI64($l0 + 1464, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l0 + 1456, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l0 + 1448, (namespace\__loadI64($l2)));
namespace\__storeI64($l0 + 1400, (namespace\__loadI64($l4)));
namespace\__storeI64($l0 + 1408, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l0 + 1416, (namespace\__loadI64($l4 + 16)));
goto B100;
B8506:
namespace\__storeI64($l0 + 1392, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l0 + 1384, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l0 + 1376, (namespace\__loadI64($l2)));
namespace\__storeI64($l0 + 1424, (namespace\__loadI64($l4)));
namespace\__storeI64($l0 + 1432, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l0 + 1440, (namespace\__loadI64($l4 + 16)));
goto B100;
B1085:
$l8 = (F1066::run($l4));
if (((($l8 & 255) !== 1))) { goto B99; }
$l4 = (((($l8 >> 32) & 4294967295)) & 0xFFFFFFFF);
if (((($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) < namespace\__s32(1)))) { goto B99; }
if ((($l12 !== 143))) { goto B8606; }
namespace\__storeI32($l0 + 3020, $l4);
goto B100;
B8606:
namespace\__storeI32($l0 + 3024, $l4);
goto B100;
B1084:
namespace\f65(($l7 + 2120) & 0xFFFFFFFF, $l3);
$l8 = (namespace\__loadI64($l7 + 2136));
namespace\__storeI64($l7 + 5320, $l8);
namespace\__storeI64($l7 + 5312, (namespace\__loadI64($l7 + 2128)));
namespace\__storeI64($l7 + 5304, (namespace\__loadI64($l7 + 2120)));
F284::run(($l7 + 2096) & 0xFFFFFFFF, ($l7 + 5304) & 0xFFFFFFFF);
$l11 = (namespace\__loadI64($l7 + 2112));
namespace\__storeI64($l7 + 8472, $l11);
namespace\__storeI64($l7 + 8464, (namespace\__loadI64($l7 + 2104)));
namespace\__storeI64($l7 + 8456, (namespace\__loadI64($l7 + 2096)));
if ((($l8 < 1))) { goto B8631; }
namespace\f64(($l7 + 5304) & 0xFFFFFFFF);
B8631:
$l4 = (namespace\f63(1222840, ($l7 + 8456) & 0xFFFFFFFF));
if ((($l11 < 1))) { goto B8638; }
namespace\f64(($l7 + 8456) & 0xFFFFFFFF);
B8638:
if ((($l4 >= 11))) { goto B99; }
$l4 = (namespace\__loadI328U($l4 + 1222888));
if ((($l12 > 138))) { goto B8647; }
namespace\__storeI328($l0 + 3106, $l4);
goto B100;
B8647:
if ((($l12 > 140))) { goto B8653; }
namespace\__storeI328($l0 + 3107, $l4);
goto B100;
B8653:
namespace\__storeI328($l0 + 3108, $l4);
goto B100;
B1083:
namespace\__storeI328($l0 + 3104, 0);
goto B100;
B1082:
namespace\__storeI328($l0 + 3104, 1);
goto B100;
B1081:
if ((($l8 === 0))) { goto B99; }
namespace\f80($l4);
goto B99;
B1080:
namespace\__storeF64($l0 + 2928, (namespace\__loadF64($l4)));
$l20 = (namespace\__loadF64((($l4 + 8) & 0xFFFFFFFF)));
if ((($l8 === 0))) { goto B8677; }
namespace\f80($l4);
B8677:
namespace\__storeF64($l0 + 2936, $l20);
$l9 = 1;
goto B99;
B1079:
$l20 = (namespace\__loadF64($l4));
namespace\__storeF64($l0 + 2928, $l20);
if ((($l8 === 0))) { goto B8689; }
namespace\f80($l4);
B8689:
namespace\__storeF64($l0 + 2936, $l20);
$l9 = 1;
goto B99;
B1078:
namespace\__storeI328($l0 + 3103, 0);
$l9 = 1;
goto B99;
B1077:
namespace\__storeI328($l0 + 3103, 1);
$l9 = 1;
goto B99;
B1076:
namespace\__storeI64($l7 + 5304, 0);
namespace\__storeI64($l7 + 5312, 0);
namespace\__storeI64($l7 + 5320, 0);
namespace\f65(($l7 + 2056) & 0xFFFFFFFF, $l3);
$l11 = (namespace\__loadI64($l7 + 2072));
namespace\__storeI64($l7 + 8472, $l11);
$l16 = (namespace\__loadI64($l7 + 2064));
namespace\__storeI64($l7 + 8464, $l16);
namespace\__storeI64($l7 + 8456, (namespace\__loadI64($l7 + 2056)));
F284::run(($l7 + 2032) & 0xFFFFFFFF, ($l7 + 8456) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l7 + 2048));
namespace\__storeI64($l7 + 9072, $l8);
$l15 = (namespace\__loadI64($l7 + 2040));
namespace\__storeI64($l7 + 9064, $l15);
namespace\__storeI32($l7 + 9060, (namespace\__loadI32($l7 + 2036)));
$l2 = (namespace\__loadI32($l7 + 2032));
namespace\__storeI32($l7 + 9056, $l2);
$l4 = 0;
$l9 = (int)(($l8 < -6917529027641081856));
if ((((($l9) ? (((($l8 >> 56) & 255)) & 31) : $l15) !== 4))) { goto B8731; }
$l4 = (int)(((namespace\f21(($l9) ? (($l7 + 9056) & 0xFFFFFFFF) : $l2, 1058549, 4)) === 0));
B8731:
if ((($l8 < 1))) { goto B8738; }
namespace\f64(($l7 + 9056) & 0xFFFFFFFF);
B8738:
if (($l4)) { goto B8745; }
if (((((($l11 < -6917529027641081856)) ? (((($l11 >> 56) & 255)) & 31) : $l16) !== 0))) { goto B8744; }
B8745:
if ((($l11 < 1))) { goto B8751; }
namespace\f64(($l7 + 8456) & 0xFFFFFFFF);
B8751:
namespace\__zero24($l7 + 4264);
goto B8743;
B8744:
namespace\f968(($l7 + 9136) & 0xFFFFFFFF, ($l7 + 8456) & 0xFFFFFFFF);
if ((($l11 < 1))) { goto B8762; }
namespace\f64(($l7 + 8456) & 0xFFFFFFFF);
B8762:
$l10 = (int)(($l12 === 133));
$l9 = (namespace\__loadI32($l7 + 9136));
$l15 = (namespace\__loadI64($l7 + 9144));
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l8 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B8773; }
$l4 = ($l9 + (namespace\__mul32((($l8 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l11 = (namespace\__loadI64($l4 + 16));
namespace\__storeI64($l7 + 8912, $l11);
namespace\__storeI64($l7 + 8904, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l7 + 8896, (namespace\__loadI64($l4)));
if ((($l11 > 0))) { goto B8787; }
if ((($l11 !== -5764607523034234880))) { goto B8786; }
B8787:
namespace\f115(($l7 + 8896) & 0xFFFFFFFF);
B8786:
$l11 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
if (((($l11 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B8796; }
$l2 = $l10;
goto B8795;
B8796:
$l2 = $l10;
$l16 = (F1066::run(($l9 + (namespace\__mul32((($l11 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF));
if (((($l16 & 255) !== 1))) { goto B8795; }
$l11 = (\is_int($v64 = $l8 + 2) ? $v64 : namespace\__add64($l8, 2));
$l2 = (((($l16 >> 32) & 4294967295)) & 0xFFFFFFFF);
B8795:
$l4 = (F247::run(($l7 + 5304) & 0xFFFFFFFF, 32, 1834559415));
namespace\__storeI32($l4 + 24, $l2);
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l7 + 8912)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l7 + 8904)));
namespace\__storeI64($l4, (namespace\__loadI64($l7 + 8896)));
$l8 = $l11;
continue 1;
}
B8773:
$t2461 = namespace\__loadI64($l7 + 9152);
namespace\f315($l9, $l15, $t2461);
namespace\__storeI64($l7 + 4280, (namespace\__loadI64($l7 + 5320)));
namespace\__storeI64($l7 + 4272, (namespace\__loadI64($l7 + 5312)));
namespace\__storeI64($l7 + 4264, (namespace\__loadI64($l7 + 5304)));
B8743:
if ((($l12 !== 132))) { goto B8833; }
$t2466 = namespace\__loadI32($l0 + 2408);
$t2467 = namespace\__loadI64($l0 + 2416);
$t2468 = namespace\__loadI64($l0 + 2424);
F1139::run($t2466, $t2467, $t2468);
namespace\__storeI64($l0 + 2424, (namespace\__loadI64($l7 + 4280)));
namespace\__storeI64($l0 + 2416, (namespace\__loadI64($l7 + 4272)));
namespace\__storeI64($l0 + 2408, (namespace\__loadI64($l7 + 4264)));
$l9 = 1;
goto B99;
B8833:
if ((($l12 !== 133))) { goto B8849; }
$t2473 = namespace\__loadI32($l0 + 2456);
$t2474 = namespace\__loadI64($l0 + 2464);
$t2475 = namespace\__loadI64($l0 + 2472);
F1139::run($t2473, $t2474, $t2475);
namespace\__storeI64($l0 + 2472, (namespace\__loadI64($l7 + 4280)));
namespace\__storeI64($l0 + 2464, (namespace\__loadI64($l7 + 4272)));
namespace\__storeI64($l0 + 2456, (namespace\__loadI64($l7 + 4264)));
$l9 = 1;
goto B99;
B8849:
$t2479 = namespace\__loadI32($l0 + 2432);
$t2480 = namespace\__loadI64($l0 + 2440);
$t2481 = namespace\__loadI64($l0 + 2448);
F1139::run($t2479, $t2480, $t2481);
namespace\__storeI64($l0 + 2448, (namespace\__loadI64($l7 + 4280)));
namespace\__storeI64($l0 + 2440, (namespace\__loadI64($l7 + 4272)));
namespace\__storeI64($l0 + 2432, (namespace\__loadI64($l7 + 4264)));
$l9 = 1;
goto B99;
B1075:
if ((($l11 !== 4))) { goto B8879; }
if (((namespace\f21($l14, 1054634, 4)))) { goto B8879; }
$l8 = 0;
$l4 = 0;
$l2 = 1098293;
$l11 = 0;
goto B8878;
B8879:
namespace\f65(($l7 + 1824) & 0xFFFFFFFF, $l3);
$l11 = (namespace\__loadI64($l7 + 1840));
$l8 = (namespace\__loadI64($l7 + 1832));
$l4 = (namespace\__loadI32($l7 + 1828));
$l2 = (namespace\__loadI32($l7 + 1824));
B8878:
if ((((namespace\__loadI64($l0 + 2376)) < 1))) { goto B8901; }
namespace\f64(($l0 + 2360) & 0xFFFFFFFF);
B8901:
namespace\__storeI64($l0 + 2376, $l11);
namespace\__storeI64($l0 + 2368, $l8);
namespace\__storeI32($l0 + 2364, $l4);
namespace\__storeI32($l0 + 2360, $l2);
$l9 = 1;
goto B99;
B1074:
namespace\f968(($l7 + 4312) & 0xFFFFFFFF, $l4);
$l12 = ($l0 + 2305) & 0xFFFFFFFF;
$l1 = ($l0 + 2288) & 0xFFFFFFFF;
$l9 = ((($l7 + 5304) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l10 = ($l7 + 5329) & 0xFFFFFFFF;
$l15 = (namespace\__loadI64($l7 + 4320));
$l8 = $l15;
$l3 = (namespace\__loadI32($l7 + 4312));
$l4 = $l3;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B8925; }
$l11 = (namespace\__loadI64((($l4 + 16) & 0xFFFFFFFF)));
$t2498 = namespace\__loadI64((($l4 + 8) & 0xFFFFFFFF));
$l2 = (int)(($l11 < -6917529027641081856));
if ((((($l2) ? (((($l11 >> 56) & 255)) & 31) : $t2498) !== 4))) { goto B8931; }
$t2500 = namespace\__loadI32($l4);
if ((((namespace\f21(($l2) ? $l4 : $t2500, 1054634, 4)) === 0))) { goto B8930; }
B8931:
F927::run(($l7 + 5304) & 0xFFFFFFFF, $l4, $l6);
if ((((namespace\__loadI328U($l7 + 5304)) !== 1))) { goto B8944; }
namespace\__storeI64($l7 + 4296, (namespace\__loadI64($l9)));
namespace\__storeI64($l7 + 4304, (namespace\__loadI64($l9 + 8)));
namespace\__storeI32($l7 + 4288, (namespace\__loadI32($l10)));
namespace\__storeI32($l7 + 4291, (namespace\__loadI32($l10 + 3)));
if ((((namespace\__loadI328U($l7 + 5328)) !== 1))) { goto B8930; }
namespace\__storeI64($l1 + 8, (namespace\__loadI64($l7 + 4304)));
namespace\__storeI64($l1, (namespace\__loadI64($l7 + 4296)));
namespace\__storeI328($l0 + 2304, 1);
namespace\__storeI32($l12, (namespace\__loadI32($l7 + 4288)));
namespace\__storeI32($l12 + 3, (namespace\__loadI32($l7 + 4291)));
goto B8930;
B8944:
$l11 = (F1066::run($l4));
if (((($l11 & 255) !== 1))) { goto B8930; }
$l2 = (((($l11 >> 32) & 4294967295)) & 0xFFFFFFFF);
if (((($l2 >= 0x80000000 ? $l2 - 0x100000000 : $l2) <= namespace\__s32(0)))) { goto B8930; }
namespace\__storeI32($l0 + 3028, $l2);
B8930:
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
B8925:
$t2518 = namespace\__loadI64($l7 + 4328);
namespace\f315($l3, $l15, $t2518);
$l9 = 1;
goto B99;
B1073:
if ((($l11 !== 4))) { goto B8989; }
if (((namespace\f21($l14, 1054634, 4)))) { goto B8989; }
namespace\__storeI32($l0 + 3028, 0);
$l9 = 1;
goto B99;
B8989:
$l8 = (F1066::run($l4));
if (((($l8 & 255) !== 1))) { goto B99; }
$l4 = (((($l8 >> 32) & 4294967295)) & 0xFFFFFFFF);
if (((($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) < namespace\__s32(1)))) { goto B99; }
namespace\__storeI32($l0 + 3028, $l4);
$l9 = 1;
goto B99;
B1072:
namespace\__storeI328($l0 + 3118, 0);
$l9 = 1;
goto B99;
B1071:
namespace\__storeI328($l0 + 3118, 1);
$l9 = 1;
goto B99;
B1070:
F1140::run($l0);
B1069:
namespace\__storeI328($l0 + 8, $l12);
namespace\__storeI328($l0, $l1);
namespace\__storeI64($l0 + 9, (namespace\__loadI64($l7 + 10504)));
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l7 + 10511)));
namespace\__storeI328($l0 + 33, $l2);
namespace\__storeI328($l0 + 32, $l10);
namespace\__storeI64($l0 + 24, $l8);
namespace\__storeI32($l0 + 34, (namespace\__loadI32($l7 + 10496)));
namespace\__storeI3216($l0 + 38, (namespace\__loadI3216U($l7 + 10500)));
namespace\__storeI328($l0 + 40, $l4);
namespace\__storeI64($l0 + 41, (namespace\__loadI64($l7 + 10480)));
namespace\__storeI64($l0 + 48, (namespace\__loadI64($l7 + 10487)));
namespace\__storeI328($l0 + 65, $l6);
namespace\__storeI328($l0 + 64, $l3);
namespace\__storeI64($l0 + 56, $l16);
namespace\__storeI64($l0 + 72, $l15);
namespace\__storeI64($l0 + 80, $l11);
namespace\__storeI328($l0 + 88, $l13);
namespace\__storeI32($l0 + 66, (namespace\__loadI32($l7 + 10472)));
namespace\__storeI3216($l0 + 70, (namespace\__loadI3216U($l7 + 10476)));
namespace\__storeI64($l0 + 89, (namespace\__loadI64($l7 + 5304)));
namespace\__storeI64($l0 + 97, (namespace\__loadI64($l7 + 5312)));
namespace\__storeI64($l0 + 105, (namespace\__loadI64($l7 + 5320)));
namespace\__storeI64($l0 + 112, (namespace\__loadI64($l7 + 5327)));
namespace\__storeI328($l0 + 120, $l9);
namespace\__storeF32($l0 + 136, $l22);
namespace\__storeF32($l0 + 140, $l75);
namespace\__storeF32($l0 + 144, $l76);
namespace\__storeF32($l0 + 148, $l77);
namespace\__storeI328($l0 + 168, $l14);
namespace\__storeI64($l0 + 121, (namespace\__loadI64($l7 + 10352)));
namespace\__storeI64($l0 + 128, (namespace\__loadI64($l7 + 10359)));
namespace\__storeI64($l0 + 160, (namespace\__loadI64($l7 + 10328)));
namespace\__storeI64($l0 + 152, (namespace\__loadI64($l7 + 10320)));
$l9 = 1;
goto B99;
B1068:
if ((($l11 !== 4))) { goto B9073; }
if (((namespace\f21($l14, 1054634, 4)))) { goto B9073; }
namespace\__storeI64($l0 + 2952, 0);
$l9 = 1;
goto B99;
B9073:
namespace\f65(($l7 + 1312) & 0xFFFFFFFF, $l4);
$l8 = (namespace\__loadI64($l7 + 1328));
namespace\__storeI64($l7 + 4376, $l8);
$l11 = (namespace\__loadI64($l7 + 1320));
namespace\__storeI64($l7 + 4368, $l11);
namespace\__storeI64($l7 + 4360, (namespace\__loadI64($l7 + 1312)));
if (((((namespace\f66(($l7 + 4360) & 0xFFFFFFFF, 1219960)) & 1) === 0))) { goto B9096; }
namespace\f67(($l7 + 1240) & 0xFFFFFFFF, ($l7 + 4360) & 0xFFFFFFFF, 5, (($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l11);
$l15 = (namespace\__loadI64($l7 + 1256));
namespace\__storeI64($l7 + 3448, $l15);
namespace\__storeI64($l7 + 3440, (namespace\__loadI64($l7 + 1248)));
namespace\__storeI64($l7 + 3432, (namespace\__loadI64($l7 + 1240)));
namespace\f65(($l7 + 1216) & 0xFFFFFFFF, ($l7 + 3432) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l7 + 1232));
$l11 = (namespace\__loadI64($l7 + 1224));
$l4 = (namespace\__loadI32($l7 + 1220));
$l2 = (namespace\__loadI32($l7 + 1216));
if ((($l15 < 1))) { goto B9117; }
namespace\f64(($l7 + 3432) & 0xFFFFFFFF);
B9117:
if ((((namespace\__loadI64($l7 + 4376)) >= 1))) { goto B9095; }
goto B9094;
B9096:
if (((((namespace\f923(($l7 + 4360) & 0xFFFFFFFF, 1219816)) & 1) === 0))) { goto B9093; }
$l8 = (($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l11;
$l11 = (\is_int($v64 = $l8 + -5) ? $v64 : namespace\__add64($l8, -5));
if (((($l8 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B9092; }
namespace\f67(($l7 + 1288) & 0xFFFFFFFF, ($l7 + 4360) & 0xFFFFFFFF, 0, $l11);
$l15 = (namespace\__loadI64($l7 + 1304));
namespace\__storeI64($l7 + 3424, $l15);
namespace\__storeI64($l7 + 3416, (namespace\__loadI64($l7 + 1296)));
namespace\__storeI64($l7 + 3408, (namespace\__loadI64($l7 + 1288)));
namespace\f65(($l7 + 1264) & 0xFFFFFFFF, ($l7 + 3408) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l7 + 1280));
$l11 = (namespace\__loadI64($l7 + 1272));
$l4 = (namespace\__loadI32($l7 + 1268));
$l2 = (namespace\__loadI32($l7 + 1264));
if ((($l15 < 1))) { goto B9151; }
namespace\f64(($l7 + 3408) & 0xFFFFFFFF);
B9151:
if ((((namespace\__loadI64($l7 + 4376)) < 1))) { goto B9094; }
B9095:
namespace\f64(($l7 + 4360) & 0xFFFFFFFF);
B9094:
namespace\__storeI64($l7 + 4376, $l8);
namespace\__storeI64($l7 + 4368, $l11);
namespace\__storeI32($l7 + 4364, $l4);
namespace\__storeI32($l7 + 4360, $l2);
B9093:
if (((((namespace\f325(($l7 + 4360) & 0xFFFFFFFF, 1233720)) & 1) === 0))) { goto B9169; }
F1062::run(($l7 + 4336) & 0xFFFFFFFF, ($l7 + 4360) & 0xFFFFFFFF, 47);
if ((((namespace\__loadI64($l7 + 4376)) < 1))) { goto B9174; }
namespace\f64(($l7 + 4360) & 0xFFFFFFFF);
B9174:
$l4 = (namespace\__loadI32($l7 + 4336));
$l8 = (namespace\__loadI64($l7 + 4344));
if ((($l8 !== 2))) { goto B9168; }
F925::run(($l7 + 1184) & 0xFFFFFFFF, $l4);
if ((((namespace\__loadI64($l7 + 1184)) !== 1))) { goto B9167; }
$l20 = (namespace\__loadF64($l7 + 1192));
F925::run(($l7 + 1168) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF);
$l19 = (namespace\__loadF64($l7 + 1176));
$l8 = (namespace\__loadI64($l7 + 1168));
$t2584 = namespace\__loadI64($l7 + 4352);
namespace\f315($l4, 2, $t2584);
if ((($l8 !== 1))) { goto B99; }
if (((((int)(($l20 > (0.0)))) === 0))) { goto B99; }
if (((((int)(($l19 > (0.0)))) === 0))) { goto B99; }
namespace\__storeF64($l0 + 2952, namespace\__fdiv($l20, $l19));
$l9 = 1;
goto B99;
B9169:
F925::run(($l7 + 1200) & 0xFFFFFFFF, ($l7 + 4360) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l7 + 1208));
$l11 = (namespace\__loadI64($l7 + 1200));
if ((((namespace\__loadI64($l7 + 4376)) < 1))) { goto B9214; }
namespace\f64(($l7 + 4360) & 0xFFFFFFFF);
B9214:
if ((($l11 !== 1))) { goto B99; }
if (((((int)(((\unpack('e', \pack('q', $l8))[1]) > (0.0)))) === 0))) { goto B99; }
namespace\__storeI64($l0 + 2952, $l8);
$l9 = 1;
goto B99;
B9168:
$t2594 = namespace\__loadI64($l7 + 4352);
namespace\f315($l4, $l8, $t2594);
goto B99;
B9167:
$t2595 = namespace\__loadI64($l7 + 4352);
namespace\f315($l4, 2, $t2595);
goto B99;
B9092:
namespace\f45(247901176, 3003);
namespace\__trap();
B1067:
$t2596 = namespace\__loadI32($l0 + 3052);
$l8 = (F1135::run($l3, $t2596));
if (((($l8 & 255) !== 1))) { goto B99; }
$l4 = (((($l8 >> 8) & 72057594037927935)) & 0xFFFFFFFF);
if ((($l12 !== 116))) { goto B9245; }
$l9 = 1;
namespace\__storeI328($l0 + 2798, 1);
namespace\__storeI32($l0 + 2792, $l4);
goto B99;
B9245:
$l9 = 1;
namespace\__storeI328($l0 + 2814, 1);
namespace\__storeI32($l0 + 2808, $l4);
goto B99;
B1066:
$l4 = (F1141::run($l4)) & 255;
if ((($l4 === 10))) { goto B99; }
if ((($l12 !== 115))) { goto B9262; }
namespace\__storeI328($l0 + 2796, $l4);
$l9 = 1;
goto B99;
B9262:
namespace\__storeI328($l0 + 2812, $l4);
$l9 = 1;
goto B99;
B1065:
F1142::run(($l7 + 1136) & 0xFFFFFFFF, $l3, $l6);
if ((((namespace\__loadI64($l7 + 1136)) !== 1))) { goto B99; }
$l8 = (namespace\__loadI64($l7 + 1144));
if ((($l12 !== 114))) { goto B9279; }
$l9 = 1;
namespace\__storeI328($l0 + 2797, 1);
namespace\__storeI64($l0 + 2784, $l8);
goto B99;
B9279:
$l9 = 1;
namespace\__storeI328($l0 + 2813, 1);
namespace\__storeI64($l0 + 2800, $l8);
goto B99;
B1064:
$t2607 = namespace\__loadI32($l0 + 3052);
F1143::run(($l7 + 4384) & 0xFFFFFFFF, $l3, $t2607, $l6);
if ((($l12 !== 113))) { goto B9294; }
namespace\__storeI328($l0 + 2798, (namespace\__loadI328U($l7 + 4398)));
namespace\__storeI3216($l0 + 2796, (namespace\__loadI3216U($l7 + 4396)));
namespace\__storeI32($l0 + 2792, (namespace\__loadI32($l7 + 4392)));
namespace\__storeF64($l0 + 2784, (namespace\__loadF64($l7 + 4384)));
$l9 = 1;
goto B99;
B9294:
namespace\__storeI64($l0 + 2808, (namespace\__loadI64($l7 + 4392)));
namespace\__storeI64($l0 + 2800, (namespace\__loadI64($l7 + 4384)));
$l9 = 1;
goto B99;
B1063:
$l9 = 1;
namespace\__storeI328($l0 + 3112, ($l5 & 1) ? 1 : 2);
goto B99;
B1062:
$l9 = 1;
namespace\__storeI328($l0 + 3112, ($l5 & 1) ? 2 : 1);
goto B99;
B1061:
namespace\__storeI328($l0 + 3112, 0);
$l9 = 1;
goto B99;
B1060:
namespace\__storeI328($l0 + 3112, 3);
$l9 = 1;
goto B99;
B1059:
namespace\__storeI328($l0 + 3112, 2);
$l9 = 1;
goto B99;
B1058:
$l9 = 1;
namespace\__storeI328($l0 + 3112, 1);
goto B99;
B1057:
$l9 = 1;
namespace\__storeI328($l0 + 3139, 1);
namespace\__storeI328($l0 + 3111, 0);
goto B99;
B1056:
namespace\__storeI328($l0 + 3139, 0);
$l9 = 1;
namespace\__storeI328($l0 + 3111, ($l5 & 1) ? 1 : 2);
goto B99;
B1055:
namespace\__storeI328($l0 + 3139, 0);
$l9 = 1;
namespace\__storeI328($l0 + 3111, ($l5 & 1) ? 2 : 1);
goto B99;
B1054:
namespace\__storeI328($l0 + 3139, 0);
namespace\__storeI328($l0 + 3111, 0);
$l9 = 1;
goto B99;
B1053:
namespace\__storeI328($l0 + 3139, 0);
namespace\__storeI328($l0 + 3111, 2);
$l9 = 1;
goto B99;
B1052:
namespace\__storeI328($l0 + 3139, 0);
$l9 = 1;
namespace\__storeI328($l0 + 3111, 1);
goto B99;
B1051:
namespace\f968(($l7 + 4424) & 0xFFFFFFFF, $l4);
$l8 = (namespace\__loadI64($l7 + 4432));
if ((namespace\__ltu64(-3, ((\is_int($v64 = $l8 + -3) ? $v64 : namespace\__add64($l8, -3)))))) { goto B9370; }
$t2617 = namespace\__loadI32($l7 + 4424);
$t2618 = namespace\__loadI64($l7 + 4440);
namespace\f315($t2617, $l8, $t2618);
goto B99;
B9370:
$l4 = (namespace\__loadI32($l7 + 4424));
if ((((1 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B9384; }
$l11 = (namespace\__loadI64($l4 + 16));
namespace\__storeI64($l7 + 3640, $l11);
namespace\__storeI64($l7 + 3632, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l7 + 3624, (namespace\__loadI64($l4)));
if ((($l11 > 0))) { goto B9383; }
if ((($l11 === -5764607523034234880))) { goto B9383; }
goto B9382;
B9384:
$l11 = (namespace\__loadI64((($l4 + 40) & 0xFFFFFFFF)));
namespace\__storeI64($l7 + 3640, $l11);
namespace\__storeI64($l7 + 3632, (namespace\__loadI64((($l4 + 32) & 0xFFFFFFFF))));
namespace\__storeI64($l7 + 3624, (namespace\__loadI64((($l4 + 24) & 0xFFFFFFFF))));
if ((($l11 > 0))) { goto B9383; }
if ((($l11 !== -5764607523034234880))) { goto B9382; }
B9383:
namespace\f115(($l7 + 3624) & 0xFFFFFFFF);
B9382:
$l11 = (namespace\__loadI64($l7 + 3640));
namespace\__storeI64($l7 + 4416, $l11);
$l15 = (namespace\__loadI64($l7 + 3632));
namespace\__storeI64($l7 + 4408, $l15);
namespace\__storeI64($l7 + 4400, (namespace\__loadI64($l7 + 3624)));
$l2 = (int)(($l11 < -6917529027641081856));
if ((((($l2) ? (((($l11 >> 56) & 255)) & 31) : $l15) !== 8))) { goto B9423; }
$t2635 = namespace\__loadI32($l7 + 4400);
if (((namespace\f21(($l2) ? (($l7 + 4400) & 0xFFFFFFFF) : $t2635, 1058608, 8)))) { goto B9423; }
$l2 = 2;
if ((($l11 < 1))) { goto B9422; }
namespace\f64(($l7 + 3624) & 0xFFFFFFFF);
goto B9422;
B9423:
$l2 = (F1144::run(($l7 + 4400) & 0xFFFFFFFF)) & 255;
if ((($l11 < 1))) { goto B9439; }
namespace\f64(($l7 + 4400) & 0xFFFFFFFF);
B9439:
if ((($l2 !== 8))) { goto B9422; }
$t2642 = namespace\__loadI64($l7 + 4440);
namespace\f315($l4, $l8, $t2642);
goto B99;
B9422:
if ((($l12 === 109))) { goto B9450; }
$l10 = (F921::run($l4));
$t2645 = namespace\__loadI64($l7 + 4440);
namespace\f315($l4, $l8, $t2645);
$l4 = $l10 & 255;
if ((($l4 === 9))) { goto B99; }
namespace\__storeI328($l0 + 3116, $l2);
namespace\__storeI328($l0 + 3098, $l4);
$l9 = 1;
goto B99;
B9450:
$l10 = (F1132::run($l4));
$t2648 = namespace\__loadI64($l7 + 4440);
namespace\f315($l4, $l8, $t2648);
$l4 = $l10 & 255;
if ((($l4 === 8))) { goto B99; }
namespace\__storeI328($l0 + 3115, $l2);
namespace\__storeI328($l0 + 3097, $l4);
$l9 = 1;
goto B99;
B1050:
$l4 = (F1144::run($l4)) & 255;
if ((($l4 === 8))) { goto B99; }
if ((($l12 !== 107))) { goto B9481; }
namespace\__storeI328($l0 + 3115, $l4);
$l9 = 1;
goto B99;
B9481:
namespace\__storeI328($l0 + 3116, $l4);
$l9 = 1;
goto B99;
B1049:
F1116::run(($l7 + 4448) & 0xFFFFFFFF, $l3, $l6);
if ((($l12 === 104))) { goto B9495; }
$l4 = ($l0 + 2264) & 0xFFFFFFFF;
if (((((int)(((namespace\__loadI64($l0 + 2280)) === 0))) === 0))) { goto B9494; }
goto B9493;
B9495:
$l4 = ($l0 + 2240) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2256)) === 0))) { goto B9505; }
namespace\f80((namespace\__loadI6432U($l4)));
B9505:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l7 + 4464)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l7 + 4456)));
namespace\__storeI64($l4, (namespace\__loadI64($l7 + 4448)));
$l9 = 1;
goto B99;
B9494:
namespace\f80((namespace\__loadI6432U($l4)));
B9493:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l7 + 4464)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l7 + 4456)));
namespace\__storeI64($l4, (namespace\__loadI64($l7 + 4448)));
$l9 = 1;
goto B99;
B1048:
F1126::run(($l7 + 4496) & 0xFFFFFFFF, $l3);
if ((($l12 !== 95))) { goto B9534; }
$l4 = ($l0 + 424) & 0xFFFFFFFF;
F1127::run($l4);
namespace\__copy($__bloodpdfEngineM, $l4, ($l7 + 4496) & 0xFFFFFFFF, 88);
$l9 = 1;
goto B99;
B9534:
$l4 = ($l0 + 512) & 0xFFFFFFFF;
F1127::run($l4);
namespace\__copy($__bloodpdfEngineM, $l4, ($l7 + 4496) & 0xFFFFFFFF, 88);
$l9 = 1;
goto B99;
B1047:
$l2 = ($l7 + 4656) & 0xFFFFFFFF;
if ((($l11 !== 7))) { goto B9553; }
if ((((namespace\f21($l14, 1059980, 7)) === 0))) { goto B9552; }
B9553:
if (((namespace\f66($l4, 1228832)) & 1)) { goto B9552; }
if (((((namespace\f66($l4, 1228904)) & 1) === 0))) { goto B9551; }
B9552:
namespace\__fill($__bloodpdfEngineM, ($l7 + 4632) & 0xFFFFFFFF, 0, 48);
$l4 = 1;
goto B9550;
B9551:
F1145::run(($l7 + 4632) & 0xFFFFFFFF, $l3, $l6);
$l4 = 0;
B9550:
namespace\__storeI64($l7 + 4624, (namespace\__loadI64($l7 + 4648)));
namespace\__storeI64($l7 + 4616, (namespace\__loadI64($l7 + 4640)));
namespace\__storeI64($l7 + 4608, (namespace\__loadI64($l7 + 4632)));
namespace\__storeI64($l7 + 4584, (namespace\__loadI64($l2)));
namespace\__storeI64($l7 + 4592, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l7 + 4600, (namespace\__loadI64($l2 + 16)));
if ((($l12 !== 93))) { goto B9586; }
namespace\__storeI328($l0 + 3101, $l4);
$l4 = ($l0 + 2072) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2088)) === 0))) { goto B9591; }
namespace\f80((namespace\__loadI6432U($l4)));
B9591:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l7 + 4624)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l7 + 4616)));
namespace\__storeI64($l4, (namespace\__loadI64($l7 + 4608)));
$t2687 = namespace\__loadI32($l0 + 2120);
$t2688 = namespace\__loadI64($l0 + 2128);
$t2689 = namespace\__loadI64($l0 + 2136);
F1115::run($t2687, $t2688, $t2689);
namespace\__storeI64($l0 + 2136, (namespace\__loadI64($l7 + 4600)));
namespace\__storeI64($l0 + 2128, (namespace\__loadI64($l7 + 4592)));
namespace\__storeI64($l0 + 2120, (namespace\__loadI64($l7 + 4584)));
$l9 = 1;
goto B99;
B9586:
namespace\__storeI328($l0 + 3102, $l4);
$l4 = ($l0 + 2096) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2112)) === 0))) { goto B9619; }
namespace\f80((namespace\__loadI6432U($l4)));
B9619:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l7 + 4624)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l7 + 4616)));
namespace\__storeI64($l4, (namespace\__loadI64($l7 + 4608)));
$t2699 = namespace\__loadI32($l0 + 2144);
$t2700 = namespace\__loadI64($l0 + 2152);
$t2701 = namespace\__loadI64($l0 + 2160);
F1115::run($t2699, $t2700, $t2701);
namespace\__storeI64($l0 + 2160, (namespace\__loadI64($l7 + 4600)));
namespace\__storeI64($l0 + 2152, (namespace\__loadI64($l7 + 4592)));
namespace\__storeI64($l0 + 2144, (namespace\__loadI64($l7 + 4584)));
$l9 = 1;
goto B99;
B1046:
F1146::run(($l7 + 5304) & 0xFFFFFFFF, $l3, $l6);
if ((((namespace\__loadI328U($l7 + 5304)) !== 1))) { goto B99; }
$l19 = (namespace\__loadF64($l7 + 5320));
$l20 = (namespace\__loadF64($l7 + 5312));
$l4 = (namespace\__loadI328U($l7 + 5328)) & 1;
if ((($l12 >= 91))) { goto B9655; }
namespace\__storeI328($l0 + 3099, $l4);
namespace\__storeF64($l0 + 2912, $l19);
namespace\__storeF64($l0 + 2896, $l20);
$l9 = 1;
goto B99;
B9655:
namespace\__storeI328($l0 + 3100, $l4);
namespace\__storeF64($l0 + 2920, $l19);
namespace\__storeF64($l0 + 2904, $l20);
$l9 = 1;
goto B99;
B1045:
namespace\f968(($l7 + 4680) & 0xFFFFFFFF, $l3);
$l8 = (namespace\__loadI64($l7 + 4688));
if ((namespace\__ltu64(-3, ((\is_int($v64 = $l8 + -3) ? $v64 : namespace\__add64($l8, -3)))))) { goto B9671; }
$t2713 = namespace\__loadI32($l7 + 4680);
$t2714 = namespace\__loadI64($l7 + 4696);
namespace\f315($t2713, $l8, $t2714);
goto B99;
B9671:
$l4 = (namespace\__loadI32($l7 + 4680));
F1146::run(($l7 + 5304) & 0xFFFFFFFF, $l4, $l6);
if ((((namespace\__loadI328U($l7 + 5304)) === 1))) { goto B9684; }
$t2718 = namespace\__loadI64($l7 + 4696);
namespace\f315($l4, $l8, $t2718);
goto B99;
B9684:
$l2 = (namespace\__loadI328U($l7 + 5328));
$l19 = (namespace\__loadF64($l7 + 5320));
$l20 = (namespace\__loadF64($l7 + 5312));
if ((($l8 !== 2))) { goto B9699; }
F1146::run(($l7 + 5304) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF, $l6);
$t2723 = namespace\__loadI64($l7 + 4696);
namespace\f315($l4, 2, $t2723);
if ((((namespace\__loadI328U($l7 + 5304)) !== 1))) { goto B99; }
$l21 = (namespace\__loadF64($l7 + 5312));
$l74 = (namespace\__loadF64($l7 + 5320));
$l4 = (namespace\__loadI328U($l7 + 5328));
goto B9698;
B9699:
$t2729 = namespace\__loadI64($l7 + 4696);
namespace\f315($l4, $l8, $t2729);
$l4 = $l2;
$l21 = $l20;
$l74 = $l19;
B9698:
namespace\__storeI328($l0 + 3099, $l2 & 1);
namespace\__storeF64($l0 + 2912, $l19);
namespace\__storeF64($l0 + 2896, $l20);
namespace\__storeF64($l0 + 2920, $l74);
namespace\__storeF64($l0 + 2904, $l21);
$l9 = 1;
namespace\__storeI328($l0 + 3100, $l4 & 1);
goto B99;
B1044:
F925::run(($l7 + 864) & 0xFFFFFFFF, $l4);
if ((((namespace\__loadI64($l7 + 864)) !== 1))) { goto B99; }
$t2732 = namespace\__loadI64($l7 + 872);
$l20 = \unpack('e', \pack('q', $t2732))[1];
$l20 = (($l20 < (0.0))) ? (0.0) : $l20;
if ((($l12 !== 82))) { goto B9738; }
namespace\__storeF64($l0 + 2880, $l20);
$l9 = 1;
goto B99;
B9738:
namespace\__storeF64($l0 + 2888, $l20);
$l9 = 1;
goto B99;
B1043:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l4 = ($l10 + (namespace\__mul32((($l8 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === $l8))) { goto B9763; }
$l15 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$t2736 = (namespace\f63(1220272, $l4));
if ($t2736 === 0) { goto B9762; } elseif ($t2736 === 1) { goto B9761; } elseif ($t2736 === 2) { goto B9760; } elseif ($t2736 === 3) { goto B9759; } elseif ($t2736 === 4) { goto B9755; } elseif ($t2736 === 5) { goto B9754; } elseif ($t2736 === 6) { goto B9753; } else { goto B9752; }
B9763:
namespace\f315($l10, $l11, $l16);
namespace\__storeI328($l0 + 3095, $l12);
namespace\__storeI328($l0 + 3094, $l9);
$l9 = 1;
goto B99;
B9762:
if (($l2 & 1)) { goto B9752; }
$l9 = 0;
goto B9758;
B9761:
$l9 = 1;
if (((($l2 & 1) === 0))) { goto B9758; }
goto B9752;
B9760:
if (($l2 & 1)) { goto B9752; }
$l9 = 2;
goto B9758;
B9759:
if (($l2 & 1)) { goto B9752; }
$l9 = 3;
B9758:
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l4 = ($l4 + 24) & 0xFFFFFFFF;
$l2 = 1;
continue 1;
}
B9755:
$l4 = $l1 & 1;
$l8 = $l15;
$l1 = 1;
$l12 = 0;
if ((($l4 === 0))) { continue 1; }
goto B9752;
B9754:
$l12 = 1;
$l4 = $l1 & 1;
$l8 = $l15;
$l1 = 1;
if (($l4)) { goto B9752; }
continue 1;
B9753:
$l4 = $l1 & 1;
$l12 = 2;
$l8 = $l15;
$l1 = 1;
if ((($l4 === 0))) { continue 1; }
B9752:
break;
}
namespace\f315($l10, $l11, $l16);
$l9 = 0;
goto B99;
B1042:
$t2744 = namespace\__loadI64($l7 + 4720);
namespace\f315($l10, $l11, $t2744);
goto B99;
B1041:
namespace\__storeI328($l0 + 3095, 2);
$l9 = 1;
goto B99;
B1040:
$l9 = 1;
namespace\__storeI328($l0 + 3095, 1);
goto B99;
B1039:
namespace\__storeI328($l0 + 3095, 0);
$l9 = 1;
goto B99;
B1038:
namespace\__storeI328($l0 + 3094, 3);
$l9 = 1;
goto B99;
B1037:
namespace\__storeI328($l0 + 3094, 2);
$l9 = 1;
goto B99;
B1036:
$l9 = 1;
namespace\__storeI328($l0 + 3094, 1);
goto B99;
B1035:
namespace\__storeI328($l0 + 3094, 0);
$l9 = 1;
goto B99;
B1034:
namespace\__storeI328($l0 + 3093, 0);
$l9 = 1;
goto B99;
B1033:
$l9 = 1;
namespace\__storeI328($l0 + 3093, 1);
goto B99;
B1032:
$l4 = (F1133::run($l3)) & 255;
if ((($l4 === 21))) { goto B9873; }
namespace\__storeI328($l0 + 3092, $l4);
if ((((namespace\__loadI64($l0 + 2016)) >= 1))) { goto B9872; }
goto B9871;
B9873:
namespace\f65(($l7 + 792) & 0xFFFFFFFF, $l3);
$l8 = (namespace\__loadI64($l7 + 808));
namespace\__storeI64($l7 + 4744, $l8);
$l11 = (namespace\__loadI64($l7 + 800));
namespace\__storeI64($l7 + 4736, $l11);
namespace\__storeI64($l7 + 4728, (namespace\__loadI64($l7 + 792)));
if (((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l11) === 0))) { goto B9895; }
if (((namespace\f325(($l7 + 4728) & 0xFFFFFFFF, 1245176)) & 1)) { goto B9894; }
if (((namespace\f325(($l7 + 4728) & 0xFFFFFFFF, 1235928)) & 1)) { goto B9893; }
namespace\__storeI328($l0 + 3092, 4);
if ((((namespace\__loadI64($l0 + 2016)) < 1))) { goto B9905; }
namespace\f64(($l0 + 2000) & 0xFFFFFFFF);
B9905:
namespace\__storeI64($l0 + 2004, 0);
namespace\__storeI32($l0 + 2000, 1098293);
namespace\__storeI64($l0 + 2012, 0);
namespace\__storeI32($l0 + 2020, 0);
$l4 = ($l0 + 2648) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2664)) < 1))) { goto B9916; }
namespace\f64($l4);
B9916:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l7 + 4744)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l7 + 4736)));
namespace\__storeI64($l4, (namespace\__loadI64($l7 + 4728)));
$l9 = 1;
goto B99;
B9895:
if ((($l8 < 1))) { goto B99; }
namespace\f64(($l7 + 4728) & 0xFFFFFFFF);
goto B99;
B9894:
if ((($l8 < 1))) { goto B99; }
namespace\f64(($l7 + 4728) & 0xFFFFFFFF);
goto B99;
B9893:
if ((($l8 < 1))) { goto B99; }
namespace\f64(($l7 + 4728) & 0xFFFFFFFF);
goto B99;
B9872:
namespace\f64(($l0 + 2000) & 0xFFFFFFFF);
B9871:
namespace\__storeI64($l0 + 2004, 0);
namespace\__storeI32($l0 + 2000, 1098293);
namespace\__storeI64($l0 + 2012, 0);
namespace\__storeI32($l0 + 2020, 0);
if ((((namespace\__loadI64($l0 + 2664)) < 1))) { goto B9952; }
namespace\f64(($l0 + 2648) & 0xFFFFFFFF);
B9952:
namespace\__storeI64($l0 + 2652, 0);
namespace\__storeI32($l0 + 2648, 1098293);
namespace\__storeI64($l0 + 2660, 0);
namespace\__storeI32($l0 + 2668, 0);
$l9 = 1;
goto B99;
B1031:
namespace\f64($l4);
B1030:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l4, (namespace\__loadI64($l2)));
if ((((namespace\__loadI64($l0 + 2664)) < 1))) { goto B9973; }
namespace\f64(($l0 + 2648) & 0xFFFFFFFF);
B9973:
namespace\__storeI64($l0 + 2652, 0);
namespace\__storeI32($l0 + 2648, 1098293);
namespace\__storeI64($l0 + 2660, 0);
namespace\__storeI32($l0 + 2668, 0);
$l9 = 1;
goto B99;
B1029:
$l9 = 1;
namespace\__storeI328($l0 + 3090, (namespace\f341(1220224, $l4)) & 1);
$l4 = 0;
if ((($l11 !== 8))) { goto B9990; }
$l4 = (int)(((namespace\f21($l14, 1058364, 8)) === 0));
B9990:
namespace\__storeI328($l0 + 3091, $l4);
goto B99;
B1028:
namespace\__storeI3216($l0 + 3088, 256);
$l9 = 1;
goto B99;
B1027:
namespace\__storeI3216($l0 + 3088, 0);
$l9 = 1;
goto B99;
B1026:
$l9 = 1;
namespace\__storeI3216($l0 + 3088, 1);
goto B99;
B1025:
namespace\__storeI328($l0 + 3086, 0);
if ((($l11 !== 8))) { goto B1023; }
$l4 = (int)(((namespace\f21($l14, 1056036, 8)) === 0));
B1024:
namespace\__storeI328($l0 + 3087, $l4);
$l9 = 1;
goto B99;
B1023:
namespace\__storeI328($l0 + 3087, 0);
$l9 = 1;
if ((($l11 !== 10))) { goto B99; }
if (((namespace\f21($l14, 1059769, 10)))) { goto B99; }
$l9 = 1;
namespace\__storeI328($l0 + 3090, 1);
goto B99;
B1022:
namespace\__storeI3216($l0 + 3128, 0);
$l9 = 1;
goto B99;
B1021:
$l9 = 1;
namespace\__storeI3216($l0 + 3128, 1);
goto B99;
B1020:
$l9 = 0;
$l4 = (namespace\f63(1219912, $l4));
if (((($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) < namespace\__s32(0)))) { goto B99; }
if ((($l12 === 65))) { goto B10045; }
if ((($l4 > 4))) { goto B99; }
B10045:
namespace\__storeI328($l0 + 3125, (($l4 < 5)) ? (((namespace\__shru64(8606712321, ($l4 << (3 & 63)))) & 0xFFFFFFFF)) : 0);
$l9 = 1;
if ((($l12 !== 65))) { goto B99; }
namespace\__storeI328($l0 + 3126, 0);
namespace\__storeI328($l0 + 3127, (int)(($l4 === 5)));
goto B99;
B1019:
namespace\__storeI328($l0 + 3121, 0);
$l9 = 1;
goto B99;
B1018:
$l9 = 1;
namespace\__storeI328($l0 + 3121, 1);
goto B99;
B1017:
if ((((namespace\f21($l14, 1054634, 4)) === 0))) { goto B1015; }
B1016:
F927::run(($l7 + 5304) & 0xFFFFFFFF, $l3, $l6);
if ((((namespace\__loadI328U($l7 + 5304)) !== 1))) { goto B99; }
$t2792 = ((namespace\__loadI328U($l7 + 5328)) + 4294967295) & 0xFFFFFFFF;
if ($t2792 === 0) { goto B10075; } elseif ($t2792 === 1) { goto B10076; } else { goto B99; }
B10076:
$l20 = (namespace\__loadF64($l7 + 5320));
namespace\__storeI328($l0 + 3124, 0);
namespace\__storeI64($l0 + 2960, 0);
namespace\__storeF64($l0 + 2968, $l20);
$l9 = 1;
goto B99;
B10075:
$l20 = (namespace\__loadF64($l7 + 5312));
namespace\__storeI328($l0 + 3124, 0);
namespace\__storeF64($l0 + 2960, $l20);
namespace\__storeI64($l0 + 2968, 0);
$l9 = 1;
goto B99;
B1015:
namespace\__storeI64($l0 + 2960, 0);
namespace\__storeI328($l0 + 3124, 0);
namespace\__storeI64($l0 + 2968, 0);
$l9 = 1;
goto B99;
B1014:
if ((($l11 !== 4))) { goto B10103; }
if (((namespace\f21($l14, 1058549, 4)))) { goto B10103; }
namespace\__storeI328($l0 + 3085, 0);
namespace\__storeI3216($l0 + 3083, 0);
$l9 = 1;
goto B99;
B10103:
namespace\f968(($l7 + 4784) & 0xFFFFFFFF, $l4);
$l8 = 0;
$l12 = (namespace\__loadI32($l7 + 4784));
$l15 = (namespace\__loadI64($l7 + 4792));
if ((($l15 !== 0))) { goto B10118; }
$t2801 = namespace\__loadI64($l7 + 4800);
namespace\f315($l12, 0, $t2801);
goto B99;
B10118:
$l11 = (\is_int($v64 = $l15 + 1) ? $v64 : namespace\__add64($l15, 1));
$l2 = 0;
$l16 = (namespace\__loadI64($l7 + 4800));
$l1 = 0;
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = ($l12 + (namespace\__mul32((($l8 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l10 = $l2;
$l4 = $l9;
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
if ((($l11 === $l8))) { goto B10140; }
$l9 = ($l4 + 24) & 0xFFFFFFFF;
$l2 = 1;
$t2805 = (namespace\f63(1219888, $l4));
if ($t2805 === 0) { continue 1; } elseif ($t2805 === 1) { goto B10138; } elseif ($t2805 === 2) { goto B10137; } else { goto B10139; }
}
B10140:
namespace\f315($l12, $l15, $l16);
$l9 = 1;
namespace\__storeI328($l0 + 3085, $l1 & 1);
namespace\__storeI328($l0 + 3084, $l3 & 1);
namespace\__storeI328($l0 + 3083, $l10 & 1);
goto B99;
B10139:
namespace\f315($l12, $l15, $l16);
$l9 = 0;
goto B99;
B10138:
$l3 = 1;
goto B10136;
B10137:
$l1 = 1;
B10136:
$l2 = $l10;
continue 1;
}
B1013:
F927::run(($l7 + 5304) & 0xFFFFFFFF, $l3, $l6);
if ((((namespace\__loadI328U($l7 + 5304)) !== 1))) { goto B99; }
$l4 = (namespace\__loadI328U($l7 + 5328));
namespace\__storeI64($l7 + 4824, (namespace\__loadI64($l7 + 5320)));
namespace\__storeI64($l7 + 4816, (namespace\__loadI64($l7 + 5312)));
namespace\__storeI32($l7 + 4808, (namespace\__loadI32($l7 + 5329)));
namespace\__storeI32($l7 + 4811, (namespace\__loadI32($l7 + 5332)));
if (((((($l4 + 4294967295) & 0xFFFFFFFF) & 255) >= 2))) { goto B99; }
namespace\__storeI328($l0 + 3082, 0);
namespace\__storeI64($l0 + 2576, (namespace\__loadI64($l7 + 4816)));
namespace\__storeI64($l0 + 2584, (namespace\__loadI64($l7 + 4824)));
namespace\__storeI328($l0 + 2592, $l4);
namespace\__storeI32($l0 + 2593, (namespace\__loadI32($l7 + 4808)));
namespace\__storeI32($l0 + 2596, (namespace\__loadI32($l7 + 4811)));
$l9 = 1;
goto B99;
B1012:
if ((($l20 != (256.0)))) { goto B1011; }
$l19 = \unpack('e', \pack('q', ($l8 | 4643211215818981376)))[1];
B1011:
namespace\__storeI328($l0 + 3081, 0);
namespace\__storeF64($l0 + 2872, $l19);
goto B691;
B1010:
F1117::run(($l7 + 736) & 0xFFFFFFFF, $l3, $l6);
if ((((namespace\__loadI64($l7 + 736)) !== 1))) { goto B99; }
$l8 = (namespace\__loadI64($l7 + 744));
$l20 = \unpack('e', \pack('q', $l8))[1];
if (((((int)(($l20 >= (0.0)))) === 0))) { goto B99; }
$l19 = 100000.0;
if (((((int)(($l20 < (100000.0)))) === 0))) { goto B10223; }
$l19 = $l20;
goto B10222;
B10223:
if ((($l20 != (100000.0)))) { goto B10222; }
$l19 = \unpack('e', \pack('q', ($l8 | 4681608360884174848)))[1];
B10222:
$l9 = 1;
namespace\__storeI328($l0 + 3081, 1);
namespace\__storeF64($l0 + 2872, $l19);
goto B99;
B1009:
$l9 = 0;
$l4 = (namespace\f63(1220776, $l4));
if (((($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) < namespace\__s32(0)))) { goto B99; }
if ((($l4 < 6))) { goto B10243; }
$l4 = (namespace\__loadI328U($l1 + 3079));
B10243:
namespace\__storeI328($l0 + 3079, $l4);
goto B691;
B1008:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l3 = $l4;
$l4 = $l1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l1 = $l4;
$l2 = namespace\__mul32((($l16 & 0xFFFFFFFF)), 24);
$l8 = $l16;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l15 === $l8))) { goto B10268; }
$l4 = ($l12 + $l2) & 0xFFFFFFFF;
$l11 = (namespace\__loadI64((($l4 + 16) & 0xFFFFFFFF)));
$t2831 = namespace\__loadI64((($l4 + 8) & 0xFFFFFFFF));
$l9 = (int)(($l11 < -6917529027641081856));
$l11 = namespace\__add64((($l9) ? (((($l11 >> 56) & 255)) & 31) : $t2831), -7);
if ((((2 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B10265; }
$l16 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$t2833 = ($l11 & 0xFFFFFFFF);
if ($t2833 === 0) { goto B10266; } elseif ($t2833 === 1) { goto B10265; } elseif ($t2833 === 2) { goto B10267; } else { goto B10266; }
B10268:
namespace\f315($l12, $l15, $l63);
$l9 = 1;
if (((($l10 & 1) === 0))) { goto B104; }
namespace\__storeF64($l0 + 2992, $l20);
namespace\__storeF64($l0 + 2864, $l19);
namespace\__storeI328($l0 + 3146, $l3 & 1);
namespace\__storeI328($l0 + 3145, $l1 & 1);
goto B99;
B10267:
$t2835 = namespace\__loadI32($l4);
if (((namespace\f21(($l9) ? $l4 : $t2835, 1058617, 9)))) { goto B10265; }
$l4 = 1;
if (($l3 & 1)) { goto B10261; }
continue 3;
B10266:
$t2839 = namespace\__loadI32($l4);
if ((((namespace\f21(($l9) ? $l4 : $t2839, 1057266, 7)) === 0))) { goto B10262; }
B10265:
F927::run(($l7 + 5304) & 0xFFFFFFFF, $l4, $l6);
if ((((namespace\__loadI328U($l7 + 5304)) !== 1))) { goto B10261; }
if (($l10 & 1)) { goto B10261; }
$l19 = (namespace\__loadF64($l7 + 5312));
$l20 = 0.0;
$t2847 = ((namespace\__loadI328U($l7 + 5328)) + 4294967295) & 0xFFFFFFFF;
if ($t2847 === 0) { goto B10316; } elseif ($t2847 === 1) { goto B10317; } else { goto B10261; }
B10317:
$l20 = (namespace\__loadF64($l7 + 5320));
$l19 = 0.0;
B10316:
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l2 = ($l2 + 24) & 0xFFFFFFFF;
$l10 = 1;
continue 1;
}
B10262:
$l4 = 1;
if (((($l1 & 1) === 0))) { continue 1; }
B10261:
break;
}
break;
}
namespace\f315($l12, $l15, $l63);
goto B104;
B1007:
$l9 = 0;
$l4 = (namespace\f63(1220800, $l4));
if (((($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) < namespace\__s32(0)))) { goto B99; }
if ((($l4 < 4))) { goto B10348; }
$l4 = (namespace\__loadI328U($l1 + 3077));
B10348:
namespace\__storeI328($l0 + 3077, $l4);
goto B691;
B1006:
$l4 = (namespace\__loadI328U($l1 + 3076));
$l4 = (($l4 === 4)) ? 1 : $l4;
goto B998;
B1005:
$l4 = 6;
goto B998;
B1004:
$l4 = (namespace\__loadI328U($l1 + 3076));
goto B998;
B1003:
$l4 = 3;
goto B998;
B1002:
$l4 = 5;
goto B998;
B1001:
$l4 = 2;
goto B998;
B1000:
$l4 = 1;
goto B998;
B999:
$l4 = 4;
B998:
namespace\__storeI328($l0 + 3076, $l4);
goto B691;
B997:
if ((($l11 !== 6))) { goto B10387; }
if (((namespace\f21($l14, 1056127, 6)))) { goto B10387; }
$l8 = 0;
goto B10386;
B10387:
F1117::run(($l7 + 720) & 0xFFFFFFFF, $l3, $l6);
if ((((namespace\__loadI64($l7 + 720)) !== 1))) { goto B99; }
$l8 = (namespace\__loadI64($l7 + 728));
B10386:
if ((($l12 !== 50))) { goto B10403; }
namespace\__storeI64($l0 + 2848, $l8);
goto B691;
B10403:
namespace\__storeI64($l0 + 2856, $l8);
goto B691;
B996:
F925::run(($l7 + 704) & 0xFFFFFFFF, $l4);
if ((((namespace\__loadI64($l7 + 704)) !== 1))) { goto B99; }
$l20 = (namespace\__loadF64($l7 + 712));
if (((((int)(($l20 >= (1.0)))) === 0))) { goto B99; }
if (((((int)(($l20 <= (1000.0)))) === 0))) { goto B99; }
$l20 = (namespace\f290($l20, 100.0, 900.0));
namespace\__storeI3216($l0 + 3036, (($l20 > (65535.0))) ? 65535 : ((($l20 >= (0.0))) ? (namespace\__sat_u32($l20)) : 0));
goto B691;
B995:
$t2869 = namespace\__loadI32($l7 + 4856);
$t2870 = namespace\__loadI64($l7 + 4872);
namespace\f315($t2869, 0, $t2870);
goto B99;
B994:
if ((($l11 !== 12))) { goto B10432; }
if (((namespace\f21($l14, 1053640, 12)))) { goto B10432; }
namespace\__storeI32($l0 + 3052, (namespace\__loadI32($l1 + 3052)));
goto B691;
B10432:
$t2875 = namespace\__loadI32($l1 + 3052);
$t2876 = namespace\__loadI328U($l0 + 3143);
$l8 = (F1103::run($l3, $t2875, $t2876));
if (((($l8 & 255) !== 1))) { goto B99; }
namespace\__storeI6432($l0 + 3052, (($l8 >> 8) & 72057594037927935));
goto B691;
B993:
if ((($l11 !== 4))) { goto B10451; }
if (((namespace\f21($l14, 1058549, 4)))) { goto B10451; }
$l4 = ($l0 + 1928) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 1944)) === 0))) { goto B10458; }
namespace\f80((namespace\__loadI6432U($l4)));
B10458:
namespace\__zero24($l4);
goto B691;
B10451:
namespace\__zero24($l7 + 10448);
namespace\f65(($l7 + 664) & 0xFFFFFFFF, $l3);
namespace\__storeI64($l7 + 10440, (namespace\__loadI64($l7 + 680)));
namespace\__storeI64($l7 + 10432, (namespace\__loadI64($l7 + 672)));
namespace\__storeI64($l7 + 10424, (namespace\__loadI64($l7 + 664)));
F284::run(($l7 + 640) & 0xFFFFFFFF, ($l7 + 10424) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l7 + 656));
namespace\__storeI64($l7 + 9448, $l8);
$l11 = (namespace\__loadI64($l7 + 648));
namespace\__storeI64($l7 + 9440, $l11);
namespace\__storeI32($l7 + 9436, (namespace\__loadI32($l7 + 644)));
$l2 = (namespace\__loadI32($l7 + 640));
namespace\__storeI32($l7 + 9432, $l2);
$l4 = 0;
$l9 = (int)(($l8 < -6917529027641081856));
if ((((($l9) ? (((($l8 >> 56) & 255)) & 31) : $l11) !== 4))) { goto B10493; }
$l4 = (int)(((namespace\f21(($l9) ? (($l7 + 9432) & 0xFFFFFFFF) : $l2, 1058549, 4)) === 0));
B10493:
if ((($l8 < 1))) { goto B10500; }
namespace\f64(($l7 + 9432) & 0xFFFFFFFF);
B10500:
$l8 = (namespace\__loadI64($l7 + 10440));
if (($l4)) { goto B10508; }
$t2897 = namespace\__loadI64($l7 + 10432);
$l15 = (($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t2897;
if ((($l15 !== 0))) { goto B10507; }
B10508:
if ((($l8 < 1))) { goto B104; }
namespace\f64(($l7 + 10424) & 0xFFFFFFFF);
goto B104;
B10507:
$l10 = ((($l7 + 10072) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l3 = ((($l7 + 9848) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l1 = ((($l7 + 9792) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l14 = ((($l7 + 9512) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l13 = ((($l7 + 9456) & 0xFFFFFFFF) + 40) & 0xFFFFFFFF;
$l12 = 0;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l8 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B10536; }
$t2901 = namespace\__loadI32($l7 + 10424);
$l2 = (((namespace\__loadI64($l7 + 10440)) < -6917529027641081856)) ? (($l7 + 10424) & 0xFFFFFFFF) : $t2901;
$l4 = ($l2 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l15 !== $l8))) { goto B10545; }
$l8 = $l15;
goto B10535;
B10545:
$l11 = (namespace\__loadI648U($l4));
if ((((32 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B10535; }
if (((((((namespace\__shru64(4294981120, $l11)) & 0xFFFFFFFF)) & 1) === 0))) { goto B10535; }
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
continue 1;
}
B10536:
if ((((namespace\__loadI64($l7 + 10440)) >= 1))) { goto B10534; }
goto B10532;
B10535:
$l16 = ((($l8 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN))) ? $l15 : $l8;
$l4 = ($l2 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l11 = $l8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = (int)(($l16 === $l11));
if (($l9)) { goto B10570; }
$l2 = (namespace\__loadI328U($l4));
if ((($l2 === 40))) { goto B10576; }
if ((($l2 > 32))) { goto B10581; }
if (((((namespace\__shru64(4294981120, $l2)) & 0xFFFFFFFF)) & 1)) { goto B10576; }
B10581:
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
continue 1;
B10576:
break;
}
$l16 = $l11;
B10570:
namespace\f67(($l7 + 616) & 0xFFFFFFFF, ($l7 + 10424) & 0xFFFFFFFF, $l8, $l16);
$l8 = (namespace\__loadI64($l7 + 632));
namespace\__storeI64($l7 + 10312, $l8);
namespace\__storeI64($l7 + 10304, (namespace\__loadI64($l7 + 624)));
namespace\__storeI64($l7 + 10296, (namespace\__loadI64($l7 + 616)));
F284::run(($l7 + 592) & 0xFFFFFFFF, ($l7 + 10296) & 0xFFFFFFFF);
$l70 = (namespace\__loadI64($l7 + 608));
namespace\__storeI64($l7 + 10416, $l70);
namespace\__storeI64($l7 + 10408, (namespace\__loadI64($l7 + 600)));
namespace\__storeI64($l7 + 10400, (namespace\__loadI64($l7 + 592)));
if ((($l8 < 1))) { goto B10611; }
namespace\f64(($l7 + 10296) & 0xFFFFFFFF);
B10611:
if (($l9)) { goto B10616; }
$t2922 = namespace\__loadI32($l7 + 10424);
$l4 = (((((namespace\__loadI64($l7 + 10440)) < -6917529027641081856)) ? (($l7 + 10424) & 0xFFFFFFFF) : $t2922) + (($l16 & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l4)) === 40))) { goto B10533; }
B10616:
if ((($l70 < 1))) { goto B10626; }
namespace\f64(($l7 + 10400) & 0xFFFFFFFF);
B10626:
if ((((namespace\__loadI64($l7 + 10440)) < 1))) { goto B10532; }
B10534:
namespace\f64(($l7 + 10424) & 0xFFFFFFFF);
goto B10532;
B10533:
$l16 = (\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1));
$l11 = ((($l16 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN))) ? $l15 : $l16;
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l2 = 0;
$l8 = $l16;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 !== $l8))) { goto B10645; }
$l63 = $l11;
goto B10530;
B10645:
$l9 = (namespace\__loadI328U($l4));
if ((($l9 !== 41))) { goto B10651; }
if (($l2)) { goto B10651; }
$l63 = $l8;
goto B10530;
B10651:
$t2933 = ($l9 + 4294967256) & 0xFFFFFFFF;
if ($t2933 === 0) { goto B10663; } elseif ($t2933 === 1) { goto B10662; } else { goto B10661; }
B10663:
$l2 = ($l2 + 1) & 0xFFFFFFFF;
if (($l2)) { goto B10661; }
namespace\f45(9434904, 133);
namespace\__trap();
B10662:
$l9 = ($l2 + 4294967295) & 0xFFFFFFFF;
if ((($l9 > $l2))) { goto B10531; }
$l2 = $l9;
B10661:
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
continue 1;
}
B10532:
$l8 = (namespace\__loadI64($l7 + 10464));
$l4 = (namespace\__loadI32($l7 + 10448));
$l11 = (namespace\__loadI64($l7 + 10456));
if (((((int)(($l11 === 0))) === 0))) { goto B10687; }
$l9 = 0;
if ((($l8 === 0))) { goto B99; }
namespace\f80($l4);
goto B99;
B10687:
$l2 = (namespace\__loadI32($l7 + 10452));
if ((((namespace\__loadI64($l0 + 1944)) === 0))) { goto B10700; }
namespace\f80((namespace\__loadI6432U($l0 + 1928)));
B10700:
namespace\__storeI64($l0 + 1944, $l8);
namespace\__storeI64($l0 + 1936, $l11);
namespace\__storeI32($l0 + 1932, $l2);
namespace\__storeI32($l0 + 1928, $l4);
goto B691;
B10531:
namespace\f45(9434904, 144);
namespace\__trap();
B10530:
namespace\f67(($l7 + 568) & 0xFFFFFFFF, ($l7 + 10424) & 0xFFFFFFFF, $l16, $l63);
namespace\__storeI64($l7 + 10392, (namespace\__loadI64($l7 + 584)));
namespace\__storeI64($l7 + 10384, (namespace\__loadI64($l7 + 576)));
namespace\__storeI64($l7 + 10376, (namespace\__loadI64($l7 + 568)));
F1062::run(($l7 + 9408) & 0xFFFFFFFF, ($l7 + 10376) & 0xFFFFFFFF, 44);
$l4 = (int)(($l11 !== $l8));
if ((((namespace\__loadI64($l7 + 10392)) < 1))) { goto B10725; }
namespace\f64(($l7 + 10376) & 0xFFFFFFFF);
B10725:
$l8 = $l4;
$l16 = (namespace\__loadI64($l7 + 9424));
$l11 = (namespace\__loadI64($l7 + 9416));
$l4 = (namespace\__loadI32($l7 + 9408));
$l2 = (namespace\f63(1219432, ($l7 + 10400) & 0xFFFFFFFF));
if ((($l70 < 1))) { goto B10740; }
namespace\f64(($l7 + 10400) & 0xFFFFFFFF);
B10740:
$l8 = (\is_int($v64 = $l63 + $l8) ? $v64 : namespace\__add64($l63, $l8));
$t2955 = $l2;
if ($t2955 === 0) { goto B10777; } elseif ($t2955 === 1) { goto B10775; } elseif ($t2955 === 2) { goto B10775; } elseif ($t2955 === 3) { goto B10774; } elseif ($t2955 === 4) { goto B10774; } elseif ($t2955 === 5) { goto B10774; } elseif ($t2955 === 6) { goto B10773; } elseif ($t2955 === 7) { goto B10772; } elseif ($t2955 === 8) { goto B10772; } elseif ($t2955 === 9) { goto B10772; } elseif ($t2955 === 10) { goto B10770; } elseif ($t2955 === 11) { goto B10767; } elseif ($t2955 === 12) { goto B10778; } elseif ($t2955 === 13) { goto B10766; } elseif ($t2955 === 14) { goto B10765; } elseif ($t2955 === 15) { goto B10773; } elseif ($t2955 === 16) { goto B10771; } elseif ($t2955 === 17) { goto B10764; } elseif ($t2955 === 18) { goto B10768; } elseif ($t2955 === 19) { goto B10768; } elseif ($t2955 === 20) { goto B10763; } else { goto B10746; }
B10778:
if ((((2 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B10776; }
goto B10746;
B10777:
if ((($l11 === 0))) { goto B10746; }
B10776:
F926::run(($l7 + 9384) & 0xFFFFFFFF, $l4, $l6);
$t2958 = namespace\__loadF64($l7 + 9400);
$l2 = (namespace\__loadI328U($l7 + 9384));
$l21 = ($l2) ? $t2958 : (0.0);
$t2960 = namespace\__loadF64($l7 + 9392);
$l74 = ($l2) ? $t2960 : (0.0);
if (((($l11 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B10762; }
F926::run(($l7 + 9360) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF, $l6);
namespace\f315($l4, $l11, $l16);
$l20 = 0.0;
$l19 = 0.0;
if ((((namespace\__loadI328U($l7 + 9360)) === 0))) { goto B10747; }
$l19 = (namespace\__loadF64($l7 + 9376));
$l20 = (namespace\__loadF64($l7 + 9368));
goto B10747;
B10775:
if ((($l11 === 0))) { goto B10757; }
F926::run(($l7 + 10352) & 0xFFFFFFFF, $l4, $l6);
namespace\f315($l4, $l11, $l16);
if ((((namespace\__loadI328U($l7 + 10352)) !== 1))) { continue 1; }
$l20 = (namespace\__loadF64($l7 + 10368));
$l19 = (namespace\__loadF64($l7 + 10360));
if ((($l2 !== 1))) { goto B10822; }
namespace\__storeI64($l7 + 8488, 0);
namespace\__storeF64($l7 + 8480, $l20);
namespace\__storeI64($l7 + 8472, 0);
namespace\__storeF64($l7 + 8464, $l19);
namespace\__storeI328($l7 + 8456, 0);
F928::run(($l7 + 10448) & 0xFFFFFFFF, ($l7 + 8456) & 0xFFFFFFFF);
continue 1;
B10822:
namespace\__storeF64($l7 + 9168, $l20);
namespace\__storeI64($l7 + 9160, 0);
namespace\__storeF64($l7 + 9152, $l19);
namespace\__storeI64($l7 + 9144, 0);
namespace\__storeI328($l7 + 9136, 0);
F928::run(($l7 + 10448) & 0xFFFFFFFF, ($l7 + 9136) & 0xFFFFFFFF);
continue 1;
B10774:
if ((($l11 === 0))) { goto B10757; }
F925::run(($l7 + 264) & 0xFFFFFFFF, $l4);
if ((((namespace\__loadI64($l7 + 264)) !== 1))) { goto B10746; }
$l20 = (namespace\__loadF64($l7 + 272));
if ((($l2 !== 3))) { goto B10761; }
if ((($l11 === 1))) { goto B10851; }
F925::run(($l7 + 248) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF);
$l19 = (namespace\__loadF64($l7 + 256));
$l63 = (namespace\__loadI64($l7 + 248));
namespace\f315($l4, $l11, $l16);
$l19 = (($l63 === 0)) ? $l20 : $l19;
goto B10748;
B10851:
namespace\f315($l4, 1, $l16);
$l19 = $l20;
goto B10748;
B10773:
if ((($l11 === 0))) { goto B10757; }
F922::run(($l7 + 280) & 0xFFFFFFFF, $l4);
$l70 = (namespace\__loadI64($l7 + 288));
$l63 = (namespace\__loadI64($l7 + 280));
namespace\f315($l4, $l11, $l16);
if ((($l63 !== 1))) { continue 1; }
namespace\__storeI328($l7 + 9056, 2);
namespace\__storeI64($l7 + 9064, $l70);
F928::run(($l7 + 10448) & 0xFFFFFFFF, ($l7 + 9056) & 0xFFFFFFFF);
continue 1;
B10772:
if ((($l11 === 0))) { goto B10757; }
F922::run(($l7 + 312) & 0xFFFFFFFF, $l4);
if ((((namespace\__loadI64($l7 + 312)) !== 1))) { goto B10746; }
$l63 = (namespace\__loadI64($l7 + 320));
if ((($l2 !== 7))) { goto B10890; }
if ((($l11 === 1))) { goto B10760; }
F922::run(($l7 + 296) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF);
$l71 = (namespace\__loadI64($l7 + 304));
$l70 = (namespace\__loadI64($l7 + 296));
namespace\f315($l4, $l11, $l16);
if ((($l70 !== 1))) { goto B10749; }
namespace\__storeI64($l7 + 9304, $l63);
namespace\__storeI328($l7 + 9296, 3);
namespace\__storeI64($l7 + 9312, $l71);
F928::run(($l7 + 10448) & 0xFFFFFFFF, ($l7 + 9296) & 0xFFFFFFFF);
continue 1;
B10890:
namespace\f315($l4, $l11, $l16);
if ((($l2 !== 9))) { goto B10749; }
namespace\__storeI64($l7 + 10248, $l63);
namespace\__storeI328($l7 + 10240, 5);
F928::run(($l7 + 10448) & 0xFFFFFFFF, ($l7 + 10240) & 0xFFFFFFFF);
continue 1;
B10771:
if ((!((15 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B10746; }
goto B10769;
B10770:
if ((!((5 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B10746; }
B10769:
F925::run(($l7 + 408) & 0xFFFFFFFF, $l4);
$l20 = (namespace\__loadF64($l7 + 416));
$l70 = (namespace\__loadI64($l7 + 408));
F925::run(($l7 + 392) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF);
$l19 = (namespace\__loadF64($l7 + 400));
$l71 = (namespace\__loadI64($l7 + 392));
$l2 = (int)(($l2 === 10));
$l9 = ($l4 + (($l2) ? 48 : 96)) & 0xFFFFFFFF;
F925::run(($l7 + 376) & 0xFFFFFFFF, $l9);
$l21 = (namespace\__loadF64($l7 + 384));
$l72 = (namespace\__loadI64($l7 + 376));
F925::run(($l7 + 360) & 0xFFFFFFFF, ($l9 + 24) & 0xFFFFFFFF);
$l63 = ($l2) ? 4 : 12;
if ((!(($l63 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B10759; }
$l65 = (namespace\__loadI64($l7 + 360));
$l74 = (namespace\__loadF64($l7 + 368));
F925::run(($l7 + 344) & 0xFFFFFFFF, ($l4 + (namespace\__mul32((($l63 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$l63 = $l63 | 1;
if ((!(($l63 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B10758; }
$l59 = (namespace\__loadI64($l7 + 352));
$l62 = (namespace\__loadI64($l7 + 344));
F925::run(($l7 + 328) & 0xFFFFFFFF, ($l4 + (namespace\__mul32((($l63 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$l63 = (namespace\__loadI64($l7 + 328));
$l78 = (namespace\__loadF64($l7 + 336));
namespace\f315($l4, $l11, $l16);
namespace\__storeF64($l7 + 10168, (($l62 === 0)) ? (0.0) : ((\unpack('e', \pack('q', $l59))[1]) * (0.75)));
namespace\__storeF64($l7 + 10160, (($l65 === 0)) ? (1.0) : $l74);
namespace\__storeF64($l7 + 10152, (($l72 === 0)) ? (0.0) : $l21);
namespace\__storeF64($l7 + 10144, (($l71 === 0)) ? (0.0) : $l19);
namespace\__storeF64($l7 + 10136, (($l70 === 0)) ? (1.0) : $l20);
namespace\__storeI328($l7 + 10128, 6);
namespace\__storeF64($l7 + 10176, (($l63 === 0)) ? (0.0) : ($l78 * (0.75)));
F928::run(($l7 + 10448) & 0xFFFFFFFF, ($l7 + 10128) & 0xFFFFFFFF);
continue 1;
B10768:
if ((($l11 === 0))) { goto B10757; }
F922::run(($l7 + 488) & 0xFFFFFFFF, $l4);
$l70 = (namespace\__loadI64($l7 + 496));
$l63 = (namespace\__loadI64($l7 + 488));
namespace\f315($l4, $l11, $l16);
if ((($l63 !== 1))) { continue 1; }
if (((($l12 & 1) === 0))) { goto B10983; }
namespace\__storeI64($l7 + 9744, $l70);
namespace\__storeI328($l7 + 9736, (($l2 === 18)) ? 8 : 9);
F928::run(($l7 + 10448) & 0xFFFFFFFF, ($l7 + 9736) & 0xFFFFFFFF);
$l12 = 1;
continue 1;
B10983:
$l20 = (F211::run((\unpack('e', \pack('q', $l70))[1]) * (0.017453292519943295)));
namespace\__storeI328($l7 + 9680, 1);
$l4 = (int)(($l2 === 18));
namespace\__storeF64($l7 + 9696, ($l4) ? $l20 : (1.0));
namespace\__storeF64($l7 + 9688, ($l4) ? (1.0) : $l20);
F928::run(($l7 + 10448) & 0xFFFFFFFF, ($l7 + 9680) & 0xFFFFFFFF);
$l12 = 0;
continue 1;
B10767:
if ((($l11 === 0))) { goto B10757; }
F927::run(($l7 + 10320) & 0xFFFFFFFF, $l4, $l6);
if ((((namespace\__loadI328U($l7 + 10320)) === 0))) { goto B10751; }
namespace\f315($l4, $l11, $l16);
goto B10750;
B10766:
if ((($l11 === 0))) { goto B10757; }
F925::run(($l7 + 440) & 0xFFFFFFFF, $l4);
$l63 = (namespace\__loadI64($l7 + 440));
namespace\f315($l4, $l11, $l16);
if ((($l63 === 0))) { continue 1; }
namespace\__storeI64($l7 + 10032, 4607182418800017408);
namespace\__storeI64($l7 + 10024, 4607182418800017408);
namespace\__storeI328($l7 + 10016, 1);
F928::run(($l7 + 10448) & 0xFFFFFFFF, ($l7 + 10016) & 0xFFFFFFFF);
continue 1;
B10765:
if ((!((2 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B10746; }
F925::run(($l7 + 472) & 0xFFFFFFFF, $l4);
$l20 = (namespace\__loadF64($l7 + 480));
$l63 = (namespace\__loadI64($l7 + 472));
F925::run(($l7 + 456) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF);
$l19 = (namespace\__loadF64($l7 + 464));
$l70 = (namespace\__loadI64($l7 + 456));
namespace\f315($l4, $l11, $l16);
namespace\__storeF64($l7 + 9968, (($l63 === 0)) ? (1.0) : $l20);
namespace\__storeI328($l7 + 9960, 1);
namespace\__storeF64($l7 + 9976, (($l70 === 0)) ? (1.0) : $l19);
F928::run(($l7 + 10448) & 0xFFFFFFFF, ($l7 + 9960) & 0xFFFFFFFF);
continue 1;
B10764:
if ((($l11 === 0))) { goto B10757; }
F927::run(($l7 + 10320) & 0xFFFFFFFF, $l4, $l6);
namespace\f315($l4, $l11, $l16);
if ((((namespace\__loadI328U($l7 + 10320)) !== 1))) { goto B10752; }
if ((((namespace\__loadI328U($l7 + 10344)) !== 1))) { goto B11051; }
$l20 = (namespace\__loadF64($l7 + 10328));
if ((($l20 > (0.0)))) { goto B10753; }
B11051:
namespace\__storeI64($l3, 0);
namespace\__storeI64($l3 + 8, 0);
namespace\__storeI64($l3 + 16, 0);
namespace\__storeI64($l3 + 24, 0);
namespace\__storeI328($l7 + 9848, 0);
F928::run(($l7 + 10448) & 0xFFFFFFFF, ($l7 + 9848) & 0xFFFFFFFF);
$l12 = 1;
continue 1;
B10763:
if ((!((3 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B10746; }
F925::run(($l7 + 552) & 0xFFFFFFFF, $l4);
$l74 = (namespace\__loadF64($l7 + 560));
$l70 = (namespace\__loadI64($l7 + 552));
F925::run(($l7 + 536) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF);
$l20 = (namespace\__loadF64($l7 + 544));
$l71 = (namespace\__loadI64($l7 + 536));
F925::run(($l7 + 520) & 0xFFFFFFFF, ($l4 + 48) & 0xFFFFFFFF);
$l78 = (namespace\__loadF64($l7 + 528));
$l72 = (namespace\__loadI64($l7 + 520));
F922::run(($l7 + 504) & 0xFFFFFFFF, ($l4 + 72) & 0xFFFFFFFF);
$l19 = (namespace\__loadF64($l7 + 512));
$l63 = (namespace\__loadI64($l7 + 504));
namespace\f315($l4, $l11, $l16);
if ((($l63 !== 1))) { continue 1; }
$l21 = (($l71 === 0)) ? (0.0) : $l20;
$l20 = (($l72 === 0)) ? (0.0) : $l78;
$l74 = (($l70 === 0)) ? (0.0) : $l74;
$l4 = (int)(($l74 != (0.0)));
if (($l4)) { goto B11096; }
if ((($l21 != (0.0)))) { goto B11096; }
if ((($l20 != (0.0)))) { goto B10754; }
B11096:
$l78 = (($l74 * $l74) + ($l21 * $l21)) + ($l20 * $l20);
if ((($l20 != (0.0)))) { goto B10755; }
if ((($l78 > (0.0)))) { goto B10756; }
goto B10755;
B10762:
namespace\f315($l4, $l11, $l16);
$l20 = 0.0;
$l19 = 0.0;
goto B10747;
B10761:
namespace\f315($l4, $l11, $l16);
$l4 = (int)(($l2 === 4));
$l19 = ($l4) ? (1.0) : $l20;
$l20 = ($l4) ? $l20 : (1.0);
goto B10748;
B10760:
namespace\f315($l4, 1, $l16);
goto B10749;
B10759:
namespace\f48(9434904, 438);
namespace\__trap();
B10758:
namespace\f48(9434904, 447);
namespace\__trap();
B10757:
namespace\f315($l4, 0, $l16);
continue 1;
B10756:
if ((($l12 | ($l4 & ((int)(($l21 != (0.0)))))) & 1)) { goto B10755; }
$l20 = (F211::run($l19 * (0.017453292519943295)));
namespace\__storeI328($l7 + 9568, 1);
$l4 = (int)(($l74 == (0.0)));
namespace\__storeF64($l7 + 9584, ($l4) ? (1.0) : $l20);
namespace\__storeF64($l7 + 9576, ($l4) ? $l20 : (1.0));
F928::run(($l7 + 10448) & 0xFFFFFFFF, ($l7 + 9568) & 0xFFFFFFFF);
$l12 = 0;
continue 1;
B10755:
if ((($l78 != (0.0)))) { goto B11148; }
namespace\__storeI64($l14, 0);
namespace\__storeI64($l14 + 8, 0);
namespace\__storeI64($l14 + 16, 0);
namespace\__storeI64($l14 + 24, 0);
namespace\__storeI328($l7 + 9512, 0);
F928::run(($l7 + 10448) & 0xFFFFFFFF, ($l7 + 9512) & 0xFFFFFFFF);
continue 1;
B11148:
$l19 = $l19 * (0.008726646259971648);
$l79 = (F212::run($l19));
$l80 = (F211::run($l19));
$l81 = (F212::run($l19));
$l82 = (F212::run($l19));
namespace\__storeI64($l13, 0);
namespace\__storeI64($l13 + 8, 0);
namespace\__storeI328($l7 + 9456, 6);
$l19 = sqrt($l78);
$l74 = namespace\__fdiv($l74, $l19);
$l20 = namespace\__fdiv($l20, $l19);
$l83 = $l20 * $l20;
$l78 = ($l74 * $l74) + $l83;
$t3056 = $l78 + $l78;
$l78 = $l81 * $l82;
namespace\__storeF64($l7 + 9488, (1.0) - ($t3056 * $l78));
$l19 = namespace\__fdiv($l21, $l19);
$l21 = ($l19 * $l19) + $l83;
namespace\__storeF64($l7 + 9464, (1.0) - (($l21 + $l21) * $l78));
$l19 = ($l74 * $l19) * $l78;
$l20 = $l20 * ($l79 * $l80);
$l21 = $l19 - $l20;
namespace\__storeF64($l7 + 9480, $l21 + $l21);
$l20 = $l20 + $l19;
namespace\__storeF64($l7 + 9472, $l20 + $l20);
F928::run(($l7 + 10448) & 0xFFFFFFFF, ($l7 + 9456) & 0xFFFFFFFF);
continue 1;
B10754:
namespace\__storeI328($l7 + 9624, 2);
namespace\__storeF64($l7 + 9632, (($l20 < (0.0))) ? (-$l19) : $l19);
F928::run(($l7 + 10448) & 0xFFFFFFFF, ($l7 + 9624) & 0xFFFFFFFF);
continue 1;
B10753:
namespace\__storeF64($l7 + 9912, $l20);
namespace\__storeI328($l7 + 9904, 7);
F928::run(($l7 + 10448) & 0xFFFFFFFF, ($l7 + 9904) & 0xFFFFFFFF);
$l12 = 1;
continue 1;
B10752:
namespace\__storeI64($l1, 0);
namespace\__storeI64($l1 + 8, 0);
namespace\__storeI64($l1 + 16, 0);
namespace\__storeI64($l1 + 24, 0);
namespace\__storeI328($l7 + 9792, 0);
F928::run(($l7 + 10448) & 0xFFFFFFFF, ($l7 + 9792) & 0xFFFFFFFF);
$l12 = 1;
continue 1;
B10751:
F925::run(($l7 + 424) & 0xFFFFFFFF, $l4);
$l63 = (namespace\__loadI64($l7 + 424));
namespace\f315($l4, $l11, $l16);
if ((($l63 === 0))) { continue 1; }
B10750:
namespace\__storeI64($l10, 0);
namespace\__storeI64($l10 + 8, 0);
namespace\__storeI64($l10 + 16, 0);
namespace\__storeI64($l10 + 24, 0);
namespace\__storeI328($l7 + 10072, 0);
F928::run(($l7 + 10448) & 0xFFFFFFFF, ($l7 + 10072) & 0xFFFFFFFF);
continue 1;
B10749:
namespace\__storeI64($l7 + 10192, $l63);
namespace\__storeI328($l7 + 10184, 4);
F928::run(($l7 + 10448) & 0xFFFFFFFF, ($l7 + 10184) & 0xFFFFFFFF);
continue 1;
B10748:
namespace\__storeF64($l7 + 8912, $l19);
namespace\__storeF64($l7 + 8904, $l20);
namespace\__storeI328($l7 + 8896, 1);
F928::run(($l7 + 10448) & 0xFFFFFFFF, ($l7 + 8896) & 0xFFFFFFFF);
continue 1;
B10747:
namespace\__storeF64($l7 + 5336, $l19);
namespace\__storeF64($l7 + 5328, $l21);
namespace\__storeF64($l7 + 5320, $l20);
namespace\__storeF64($l7 + 5312, $l74);
namespace\__storeI328($l7 + 5304, 0);
F928::run(($l7 + 10448) & 0xFFFFFFFF, ($l7 + 5304) & 0xFFFFFFFF);
continue 1;
B10746:
namespace\f315($l4, $l11, $l16);
continue 1;
}
B992:
if (((namespace\f21($l14, 1058549, 4)))) { goto B991; }
$l4 = ($l0 + 1808) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 1824)) === 0))) { goto B11253; }
namespace\f80((namespace\__loadI6432U($l4)));
B11253:
namespace\__zero24($l4);
goto B691;
B991:
$l9 = 0;
$t3064 = namespace\__loadI32($l0 + 3052);
F1137::run(($l7 + 4880) & 0xFFFFFFFF, $l3, $t3064, $l6, 0);
if (((((int)(((namespace\__loadI64($l7 + 4888)) === 0))) === 0))) { goto B11268; }
if ((((namespace\__loadI64($l7 + 4896)) === 0))) { goto B99; }
namespace\f80((namespace\__loadI6432U($l7 + 4880)));
goto B99;
B11268:
$l4 = ($l0 + 1808) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 1824)) === 0))) { goto B11280; }
namespace\f80((namespace\__loadI6432U($l4)));
B11280:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l7 + 4896)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l7 + 4888)));
namespace\__storeI64($l4, (namespace\__loadI64($l7 + 4880)));
goto B691;
B990:
F1147::run($l0, $l12, $l3, $l6);
goto B691;
B989:
namespace\__storeF64($l0 + 784, $l20);
goto B691;
B988:
namespace\__storeF64($l0 + 776, $l20);
goto B691;
B987:
namespace\__storeF64($l0 + 768, $l20);
goto B691;
B986:
namespace\__storeF64($l0 + 760, $l20);
goto B691;
B985:
namespace\f315($l4, $l11, $l8);
goto B104;
B984:
namespace\__storeI64($l0 + 1400, (namespace\__loadI64($l7 + 3144)));
namespace\__storeI64($l0 + 1408, (namespace\__loadI64($l7 + 3152)));
namespace\__storeI64($l0 + 1416, (namespace\__loadI64($l7 + 3160)));
namespace\__storeI64($l0 + 1424, (namespace\__loadI64($l7 + 3120)));
namespace\__storeI64($l0 + 1432, (namespace\__loadI64($l7 + 3128)));
namespace\__storeI64($l0 + 1440, (namespace\__loadI64($l7 + 3136)));
namespace\__storeI64($l0 + 1392, (namespace\__loadI64($l4 + 16)));
namespace\__storeI64($l0 + 1384, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l0 + 1376, (namespace\__loadI64($l4)));
namespace\__storeI64($l0 + 1464, (namespace\__loadI64($l7 + 3112)));
namespace\__storeI64($l0 + 1456, (namespace\__loadI64($l7 + 3104)));
namespace\__storeI64($l0 + 1448, (namespace\__loadI64($l7 + 3096)));
goto B691;
B983:
namespace\__storeI64($l0 + 1640, (namespace\__loadI64($l7 + 3144)));
namespace\__storeI64($l0 + 1648, (namespace\__loadI64($l7 + 3152)));
namespace\__storeI64($l0 + 1656, (namespace\__loadI64($l7 + 3160)));
namespace\__storeI64($l0 + 1664, (namespace\__loadI64($l7 + 3120)));
namespace\__storeI64($l0 + 1672, (namespace\__loadI64($l7 + 3128)));
namespace\__storeI64($l0 + 1680, (namespace\__loadI64($l7 + 3136)));
namespace\__storeI64($l0 + 1632, (namespace\__loadI64($l4 + 16)));
namespace\__storeI64($l0 + 1624, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l0 + 1616, (namespace\__loadI64($l4)));
namespace\__storeI64($l0 + 1704, (namespace\__loadI64($l7 + 3112)));
namespace\__storeI64($l0 + 1696, (namespace\__loadI64($l7 + 3104)));
namespace\__storeI64($l0 + 1688, (namespace\__loadI64($l7 + 3096)));
goto B691;
B982:
if (((((namespace\f923($l4, 1245272)) & 1) === 0))) { goto B981; }
$l8 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
if (((($l11 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B980; }
namespace\f67(($l7 + 176) & 0xFFFFFFFF, $l4, 10, $l8);
$l8 = (namespace\__loadI64($l7 + 192));
namespace\__storeI64($l7 + 3488, $l8);
namespace\__storeI64($l7 + 3480, (namespace\__loadI64($l7 + 184)));
namespace\__storeI64($l7 + 3472, (namespace\__loadI64($l7 + 176)));
F1062::run(($l7 + 5304) & 0xFFFFFFFF, ($l7 + 3472) & 0xFFFFFFFF, 44);
if ((($l8 < 1))) { goto B11380; }
namespace\f64(($l7 + 3472) & 0xFFFFFFFF);
B11380:
$l8 = (namespace\__loadI64($l7 + 5320));
$l4 = (namespace\__loadI32($l7 + 5304));
$l11 = (namespace\__loadI64($l7 + 5312));
if ((($l11 !== 2))) { goto B979; }
$l11 = (namespace\__loadI64($l4 + 16));
$t3112 = namespace\__loadI64($l4 + 8);
$l2 = (int)(($l11 < -6917529027641081856));
if ((((($l2) ? (((($l11 >> 56) & 255)) & 31) : $t3112) !== 4))) { goto B978; }
$t3114 = namespace\__loadI32($l4);
if (((namespace\f21(($l2) ? $l4 : $t3114, 1054634, 4)))) { goto B978; }
$l11 = (namespace\__loadI64((($l4 + 40) & 0xFFFFFFFF)));
namespace\__storeI64($l7 + 5008, $l11);
namespace\__storeI64($l7 + 5000, (namespace\__loadI64((($l4 + 32) & 0xFFFFFFFF))));
namespace\__storeI64($l7 + 4992, (namespace\__loadI64((($l4 + 24) & 0xFFFFFFFF))));
if ((($l11 > 0))) { goto B11411; }
if ((($l11 !== -5764607523034234880))) { goto B11410; }
B11411:
namespace\f115(($l7 + 4992) & 0xFFFFFFFF);
B11410:
namespace\f315($l4, 2, $l8);
namespace\__storeI64($l7 + 3456, 0);
namespace\__storeI64($l7 + 3464, 0);
$l20 = (namespace\__loadF64($l6 + 24));
namespace\__storeF64($l7 + 5040, $l20);
namespace\__storeF64($l7 + 5032, (namespace\__loadF64($l6 + 16)));
namespace\__storeF64($l7 + 5024, (namespace\__loadF64($l6 + 8)));
namespace\__storeF64($l7 + 5016, (namespace\__loadF64($l6)));
namespace\__storeF64($l7 + 5064, (namespace\__loadF64($l6 + 72)));
namespace\__storeF64($l7 + 5056, (namespace\__loadF64($l6 + 64)));
namespace\__storeF64($l7 + 5048, (namespace\__loadF64($l6 + 40)));
F1148::run(($l7 + 160) & 0xFFFFFFFF, ($l7 + 4992) & 0xFFFFFFFF, ($l7 + 3456) & 0xFFFFFFFF, $l20);
if ((((namespace\__loadI64($l7 + 160)) === 0))) { goto B11438; }
namespace\__copy($__bloodpdfEngineM, ($l7 + 3208) & 0xFFFFFFFF, ($l7 + 4992) & 0xFFFFFFFF, 80);
$l9 = 1;
if ((((namespace\__loadI328U($l0 + 336)) !== 1))) { goto B11444; }
F1149::run(($l0 + 336) & 0xFFFFFFFF);
B11444:
namespace\__storeI328($l0 + 336, 1);
namespace\__copy($__bloodpdfEngineM, ($l0 + 337) & 0xFFFFFFFF, ($l7 + 3201) & 0xFFFFFFFF, 87);
namespace\__storeI328($l0 + 1512, 0);
namespace\__storeI64($l0 + 1504, 0);
namespace\__storeI64($l0 + 1496, 0);
goto B99;
B11438:
namespace\f64(($l7 + 4992) & 0xFFFFFFFF);
goto B975;
B981:
$l9 = 0;
F1092::run(($l7 + 5304) & 0xFFFFFFFF, $l3, $l6, 0);
if ((((namespace\__loadI328U($l7 + 5304)) !== 1))) { goto B99; }
$l8 = (namespace\__loadI64($l7 + 5328));
namespace\__storeI64($l7 + 4984, $l8);
$l11 = (namespace\__loadI64($l7 + 5320));
namespace\__storeI64($l7 + 4976, $l11);
$l15 = (namespace\__loadI64($l7 + 5312));
namespace\__storeI64($l7 + 4968, $l15);
namespace\__storeI64($l0 + 1512, $l8);
namespace\__storeI64($l0 + 1504, $l11);
namespace\__storeI64($l0 + 1496, $l15);
$l4 = ($l0 + 336) & 0xFFFFFFFF;
$l9 = 1;
if ((((namespace\__loadI328U($l0 + 336)) === 1))) { goto B977; }
goto B976;
B980:
namespace\f45(247901176, 931);
namespace\__trap();
B979:
namespace\f315($l4, $l11, $l8);
goto B975;
B978:
namespace\f315($l4, 2, $l8);
goto B975;
B977:
F1149::run($l4);
B976:
namespace\__storeI328($l4, 0);
goto B99;
B975:
if ((((namespace\__loadI64($l0 + 1296)) < 1))) { goto B11498; }
namespace\f64(($l0 + 1280) & 0xFFFFFFFF);
B11498:
namespace\__storeI64($l0 + 1296, 0);
namespace\__storeI64($l0 + 1288, 11);
$l9 = 0;
namespace\__storeI32($l0 + 1284, 0);
namespace\__storeI32($l0 + 1280, 1090524);
goto B99;
B974:
namespace\__storeI64($l0 + 2064, (namespace\__loadI64($l7 + 5088)));
namespace\__storeI64($l0 + 2056, (namespace\__loadI64($l7 + 5080)));
namespace\__storeI64($l0 + 2048, (namespace\__loadI64($l7 + 5072)));
goto B691;
B973:
namespace\__storeI64($l0 + 1608, (namespace\__loadI64($l7 + 5088)));
namespace\__storeI64($l0 + 1600, (namespace\__loadI64($l7 + 5080)));
namespace\__storeI64($l0 + 1592, (namespace\__loadI64($l7 + 5072)));
goto B691;
B972:
namespace\__storeI64($l0 + 1584, (namespace\__loadI64($l7 + 5088)));
namespace\__storeI64($l0 + 1576, (namespace\__loadI64($l7 + 5080)));
namespace\__storeI64($l0 + 1568, (namespace\__loadI64($l7 + 5072)));
goto B691;
B971:
namespace\__storeI64($l0 + 1560, (namespace\__loadI64($l7 + 5088)));
namespace\__storeI64($l0 + 1552, (namespace\__loadI64($l7 + 5080)));
namespace\__storeI64($l0 + 1544, (namespace\__loadI64($l7 + 5072)));
goto B691;
B970:
namespace\__storeI64($l0 + 1536, (namespace\__loadI64($l7 + 5088)));
namespace\__storeI64($l0 + 1528, (namespace\__loadI64($l7 + 5080)));
namespace\__storeI64($l0 + 1520, (namespace\__loadI64($l7 + 5072)));
goto B691;
B969:
namespace\__storeI64($l0 + 1488, (namespace\__loadI64($l7 + 5088)));
namespace\__storeI64($l0 + 1480, (namespace\__loadI64($l7 + 5080)));
namespace\__storeI64($l0 + 1472, (namespace\__loadI64($l7 + 5072)));
goto B691;
B968:
namespace\__storeI64($l0 + 2304, (namespace\__loadI64($l7 + 5112)));
namespace\__storeI64($l0 + 2296, (namespace\__loadI64($l7 + 5104)));
namespace\__storeI64($l0 + 2288, (namespace\__loadI64($l7 + 5096)));
goto B691;
B967:
namespace\__storeI64($l0 + 1800, (namespace\__loadI64($l7 + 5112)));
namespace\__storeI64($l0 + 1792, (namespace\__loadI64($l7 + 5104)));
namespace\__storeI64($l0 + 1784, (namespace\__loadI64($l7 + 5096)));
goto B691;
B966:
namespace\__storeI64($l0 + 1776, (namespace\__loadI64($l7 + 5112)));
namespace\__storeI64($l0 + 1768, (namespace\__loadI64($l7 + 5104)));
namespace\__storeI64($l0 + 1760, (namespace\__loadI64($l7 + 5096)));
goto B691;
B965:
namespace\__storeI64($l0 + 1752, (namespace\__loadI64($l7 + 5112)));
namespace\__storeI64($l0 + 1744, (namespace\__loadI64($l7 + 5104)));
namespace\__storeI64($l0 + 1736, (namespace\__loadI64($l7 + 5096)));
goto B691;
B964:
namespace\__storeI64($l0 + 1728, (namespace\__loadI64($l7 + 5112)));
namespace\__storeI64($l0 + 1720, (namespace\__loadI64($l7 + 5104)));
namespace\__storeI64($l0 + 1712, (namespace\__loadI64($l7 + 5096)));
goto B691;
B963:
namespace\__storeI64($l0 + 1704, (namespace\__loadI64($l7 + 5112)));
namespace\__storeI64($l0 + 1696, (namespace\__loadI64($l7 + 5104)));
namespace\__storeI64($l0 + 1688, (namespace\__loadI64($l7 + 5096)));
goto B691;
B962:
namespace\__storeI64($l0 + 1680, (namespace\__loadI64($l7 + 5112)));
namespace\__storeI64($l0 + 1672, (namespace\__loadI64($l7 + 5104)));
namespace\__storeI64($l0 + 1664, (namespace\__loadI64($l7 + 5096)));
goto B691;
B961:
namespace\__storeI64($l0 + 1656, (namespace\__loadI64($l7 + 5112)));
namespace\__storeI64($l0 + 1648, (namespace\__loadI64($l7 + 5104)));
namespace\__storeI64($l0 + 1640, (namespace\__loadI64($l7 + 5096)));
goto B691;
B960:
namespace\__storeI64($l0 + 1632, (namespace\__loadI64($l7 + 5112)));
namespace\__storeI64($l0 + 1624, (namespace\__loadI64($l7 + 5104)));
namespace\__storeI64($l0 + 1616, (namespace\__loadI64($l7 + 5096)));
goto B691;
B959:
namespace\__storeI64($l0 + 1464, (namespace\__loadI64($l7 + 5112)));
namespace\__storeI64($l0 + 1456, (namespace\__loadI64($l7 + 5104)));
namespace\__storeI64($l0 + 1448, (namespace\__loadI64($l7 + 5096)));
goto B691;
B958:
namespace\__storeI64($l0 + 1440, (namespace\__loadI64($l7 + 5112)));
namespace\__storeI64($l0 + 1432, (namespace\__loadI64($l7 + 5104)));
namespace\__storeI64($l0 + 1424, (namespace\__loadI64($l7 + 5096)));
goto B691;
B957:
namespace\__storeI64($l0 + 1416, (namespace\__loadI64($l7 + 5112)));
namespace\__storeI64($l0 + 1408, (namespace\__loadI64($l7 + 5104)));
namespace\__storeI64($l0 + 1400, (namespace\__loadI64($l7 + 5096)));
goto B691;
B956:
namespace\__storeI64($l0 + 1392, (namespace\__loadI64($l7 + 5112)));
namespace\__storeI64($l0 + 1384, (namespace\__loadI64($l7 + 5104)));
namespace\__storeI64($l0 + 1376, (namespace\__loadI64($l7 + 5096)));
goto B691;
B955:
$l8 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
if (((($l11 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B11663; }
namespace\f67(($l7 + 120) & 0xFFFFFFFF, $l4, 0, $l8);
$l8 = (namespace\__loadI64($l7 + 136));
namespace\__storeI64($l7 + 3512, $l8);
namespace\__storeI64($l7 + 3504, (namespace\__loadI64($l7 + 128)));
namespace\__storeI64($l7 + 3496, (namespace\__loadI64($l7 + 120)));
F925::run(($l7 + 104) & 0xFFFFFFFF, ($l7 + 3496) & 0xFFFFFFFF);
$l15 = (namespace\__loadI64($l7 + 112));
$l11 = (namespace\__loadI64($l7 + 104));
if ((($l8 < 1))) { goto B11680; }
namespace\f64(($l7 + 3496) & 0xFFFFFFFF);
B11680:
if ((($l11 !== 1))) { goto B99; }
namespace\__storeF64($l0 + 2816, (namespace\f290(namespace\__fdiv((\unpack('e', \pack('q', $l15))[1]), (100.0)), 0.0, 1.0)));
goto B691;
B11663:
namespace\f45(247901176, 789);
namespace\__trap();
B954:
if (((namespace\f21($l14, 1054634, 4)))) { goto B953; }
namespace\__storeI32($l0 + 3008, 2294967296);
goto B691;
B953:
$l8 = (F1066::run($l4));
if (((($l8 & 255) !== 1))) { goto B99; }
namespace\__storeI6432($l0 + 3008, (($l8 >> 32) & 4294967295));
goto B691;
B952:
namespace\__storeI328($l0 + 3064, $l4);
$t3212 = namespace\__loadI328U($l0 + 3063);
namespace\__storeI328($l0 + 3062, ($l4) ? $l4 : $t3212);
goto B691;
B951:
$l2 = (F1091::run($l4)) & 255;
if ((($l2 === 5))) { goto B11714; }
if ((($l8 !== 2))) { goto B11713; }
$l10 = (F1091::run(($l4 + 24) & 0xFFFFFFFF));
$t3217 = namespace\__loadI64($l7 + 5136);
namespace\f315($l4, 2, $t3217);
$l4 = $l10 & 255;
if ((($l4 !== 5))) { goto B11712; }
goto B99;
B11714:
$t3219 = namespace\__loadI64($l7 + 5136);
namespace\f315($l4, $l8, $t3219);
goto B99;
B11713:
$t3220 = namespace\__loadI64($l7 + 5136);
namespace\f315($l4, $l8, $t3220);
$l4 = $l2;
B11712:
namespace\__storeI328($l0 + 3064, $l4);
namespace\__storeI328($l0 + 3063, $l2);
namespace\__storeI328($l0 + 3062, ($l2) ? $l2 : $l4);
goto B691;
B950:
namespace\__storeI328($l0 + 3061, 0);
goto B691;
B949:
$l9 = 1;
namespace\__storeI328($l0 + 3061, 1);
goto B99;
B948:
if (((((namespace\f923($l4, 1245272)) & 1) === 0))) { goto B947; }
namespace\f65(($l7 + 80) & 0xFFFFFFFF, $l3);
$l15 = (namespace\__loadI64($l7 + 96));
namespace\__storeI64($l7 + 3560, $l15);
namespace\__storeI64($l7 + 3552, (namespace\__loadI64($l7 + 88)));
namespace\__storeI64($l7 + 3544, (namespace\__loadI64($l7 + 80)));
namespace\f65(($l7 + 56) & 0xFFFFFFFF, $l3);
$l8 = (namespace\__loadI64($l7 + 72));
namespace\__storeI64($l7 + 3304, $l8);
$l11 = (namespace\__loadI64($l7 + 64));
namespace\__storeI64($l7 + 3296, $l11);
namespace\__storeI64($l7 + 3288, (namespace\__loadI64($l7 + 56)));
$l11 = (($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l11;
if ((($l8 < 1))) { goto B11771; }
namespace\f64(($l7 + 3288) & 0xFFFFFFFF);
B11771:
$l8 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
if (((($l11 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B946; }
namespace\f67(($l7 + 32) & 0xFFFFFFFF, ($l7 + 3544) & 0xFFFFFFFF, 8, $l8);
$l16 = (namespace\__loadI64($l7 + 48));
namespace\__storeI64($l7 + 3536, $l16);
namespace\__storeI64($l7 + 3528, (namespace\__loadI64($l7 + 40)));
namespace\__storeI64($l7 + 3520, (namespace\__loadI64($l7 + 32)));
if ((($l15 < 1))) { goto B11787; }
namespace\f64(($l7 + 3544) & 0xFFFFFFFF);
B11787:
namespace\f65(($l7 + 8) & 0xFFFFFFFF, ($l7 + 3520) & 0xFFFFFFFF);
$l11 = (namespace\__loadI64($l7 + 24));
$l8 = (namespace\__loadI64($l7 + 16));
$l2 = (namespace\__loadI32($l7 + 12));
$l4 = (namespace\__loadI32($l7 + 8));
if ((($l16 < 1))) { goto B11801; }
namespace\f64(($l7 + 3520) & 0xFFFFFFFF);
B11801:
namespace\__storeI32($l7 + 5148, $l2);
namespace\__storeI32($l7 + 5144, $l4);
namespace\__storeI64($l7 + 5160, $l11);
namespace\__storeI64($l7 + 5152, $l8);
$l2 = (int)(($l11 < -6917529027641081856));
$l8 = ($l2) ? (((($l11 >> 56) & 255)) & 31) : $l8;
if ((($l8 === 0))) { goto B11811; }
$l4 = ($l2) ? (($l7 + 5144) & 0xFFFFFFFF) : $l4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === 0))) { goto B11810; }
$l2 = (namespace\__loadI328U($l4));
if ((((int)(($l2 < 33))) & (((namespace\__shru64(4294981120, $l2)) & 0xFFFFFFFF)))) { goto B11811; }
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l4 = ($l4 + 1) & 0xFFFFFFFF;
if (((($l2 & 254) !== 40))) { continue 1; }
break;
}
B11811:
if ((($l11 < 1))) { goto B99; }
namespace\f64(($l7 + 5144) & 0xFFFFFFFF);
goto B99;
B11810:
namespace\__storeI328($l0 + 3060, 0);
$l4 = ($l0 + 2600) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 2616)) < 1))) { goto B11839; }
namespace\f64($l4);
B11839:
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l7 + 5160)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l7 + 5152)));
namespace\__storeI64($l4, (namespace\__loadI64($l7 + 5144)));
goto B691;
B947:
$l9 = 0;
$l4 = (namespace\f63(1220680, $l4));
if (((($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) < namespace\__s32(0)))) { goto B99; }
if ((((namespace\__loadI64($l0 + 2616)) < 1))) { goto B11858; }
namespace\f64(($l0 + 2600) & 0xFFFFFFFF);
B11858:
namespace\__storeI64($l0 + 2604, 0);
namespace\__storeI32($l0 + 2600, 1098293);
namespace\__storeI64($l0 + 2612, 0);
namespace\__storeI32($l0 + 2620, 0);
namespace\__storeI328($l0 + 3060, (($l4 < 4)) ? $l4 : 4);
goto B691;
B946:
namespace\f45(247901176, 543);
namespace\__trap();
B945:
if (((namespace\f21($l14, 1050310, 19)))) { goto B943; }
namespace\__storeI328($l0 + 3137, 0);
$l2 = 5;
goto B942;
B944:
if (((namespace\f21($l14, 1050297, 12)))) { goto B943; }
namespace\__storeI328($l0 + 3137, 0);
$l2 = 4;
goto B942;
B943:
$l9 = 0;
if (((($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) < namespace\__s32(0)))) { goto B99; }
namespace\__storeI328($l0 + 3137, (int)(((($l4 + 4294967275) & 0xFFFFFFFF) < 2)));
$l2 = 3;
if ((($l4 > 21))) { goto B942; }
$l2 = (namespace\__loadI328U($l4 + 1220896));
B942:
namespace\__storeI328($l0 + 3059, $l2);
goto B691;
B863:
$l9 = (F1113::run($l0, $l4, $l3, 1, $l6));
goto B99;
B799:
if ((($l11 !== 4))) { goto B690; }
if (((namespace\f21($l14, 1058549, 4)))) { goto B690; }
if ((((namespace\__loadI64($l0 + 1320)) < 1))) { goto B11910; }
namespace\f64(($l0 + 1304) & 0xFFFFFFFF);
B11910:
namespace\__storeI64($l0 + 1308, 0);
namespace\__storeI32($l0 + 1304, 1098293);
namespace\__storeI64($l0 + 1316, 0);
namespace\__storeI32($l0 + 1324, 0);
B691:
$l9 = 1;
goto B99;
B690:
if ((((namespace\__loadI64($l0 + 1296)) < 1))) { goto B11924; }
namespace\f64(($l0 + 1280) & 0xFFFFFFFF);
B11924:
namespace\__storeI64($l0 + 1296, 0);
namespace\__storeI64($l0 + 1288, 11);
$l9 = 0;
namespace\__storeI32($l0 + 1284, 0);
namespace\__storeI32($l0 + 1280, 1058722);
goto B99;
B689:
namespace\f64(($l7 + 3984) & 0xFFFFFFFF);
goto B103;
B105:
F927::run(($l7 + 5304) & 0xFFFFFFFF, $l3, $l6);
if ((((namespace\__loadI328U($l7 + 5304)) !== 1))) { goto B103; }
$l4 = (namespace\__loadI328U($l7 + 5328));
namespace\__storeI64($l7 + 5296, (namespace\__loadI64($l7 + 5320)));
namespace\__storeI64($l7 + 5288, (namespace\__loadI64($l7 + 5312)));
namespace\__storeI32($l7 + 5280, (namespace\__loadI32($l7 + 5329)));
namespace\__storeI32($l7 + 5283, (namespace\__loadI32($l7 + 5332)));
if (((((($l4 + 4294967295) & 0xFFFFFFFF) & 255) < 2))) { goto B102; }
B104:
$l9 = 0;
goto B99;
B103:
$l9 = 0;
goto B99;
B102:
namespace\__storeI64($l0 + 2320, (namespace\__loadI64($l7 + 5296)));
namespace\__storeI64($l0 + 2312, (namespace\__loadI64($l7 + 5288)));
namespace\__storeI328($l0 + 2328, $l4);
namespace\__storeI32($l0 + 2329, (namespace\__loadI32($l7 + 5280)));
namespace\__storeI32($l0 + 2332, (namespace\__loadI32($l7 + 5283)));
goto B100;
B101:
$l9 = 0;
$l8 = (namespace\__loadI64($l4 + 16));
$t3283 = namespace\__loadI64($l4 + 8);
$l2 = (int)(($l8 < -6917529027641081856));
$l8 = namespace\__add64((($l2) ? (((($l8 >> 56) & 255)) & 31) : $t3283), -5);
if ((((2 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B99; }
$t3285 = namespace\__loadI32($l4);
$l4 = ($l2) ? $l4 : $t3285;
$t3286 = ($l8 & 0xFFFFFFFF);
if ($t3286 === 0) { goto B11988; } elseif ($t3286 === 1) { goto B99; } elseif ($t3286 === 2) { goto B11987; } else { goto B11988; }
B11988:
$t3287 = namespace\__loadI6432U((($l4 + 1) & 0xFFFFFFFF));
$t3288 = namespace\__loadI6432U($l4);
$l8 = ($t3287 << (32 & 63)) | $t3288;
if ((($l8 === 7305798934770314355))) { goto B11986; }
if ((($l8 === 7308901756768840803))) { goto B11985; }
if ((($l8 === 8387236799033077365))) { goto B11986; }
goto B99;
B11987:
$t3292 = namespace\__loadI6432U((($l4 + 3) & 0xFFFFFFFF));
$t3293 = namespace\__loadI6432U($l4);
$l8 = ($t3292 << (32 & 63)) | $t3293;
if ((($l8 === 8388361560772865641))) { goto B11984; }
if ((($l8 !== 7809639177727340137))) { goto B99; }
B11986:
namespace\__storeI328($l0 + 3109, 0);
goto B100;
B11985:
$l9 = 1;
namespace\__storeI328($l0 + 3109, 1);
goto B99;
B11984:
namespace\__storeI328($l0 + 3109, (namespace\__loadI328U($l1 + 3109)));
B100:
$l9 = 1;
B99:
$__bloodpdfEngineG0 = ($l7 + 10544) & 0xFFFFFFFF;
return $l9;
}
}
