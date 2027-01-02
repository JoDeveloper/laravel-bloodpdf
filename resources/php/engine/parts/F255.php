<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F255 {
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
$l4 = ($__bloodpdfEngineG0 - 656) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
namespace\f65(($l4 + 144) & 0xFFFFFFFF, $l2);
$l5 = (namespace\__loadI64($l4 + 160));
namespace\__storeI64($l4 + 624, $l5);
$l6 = (namespace\__loadI64($l4 + 152));
namespace\__storeI64($l4 + 616, $l6);
namespace\__storeI32($l4 + 612, (namespace\__loadI32($l4 + 148)));
$l2 = (namespace\__loadI32($l4 + 144));
namespace\__storeI32($l4 + 608, $l2);
$l7 = (($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $l6;
if ((((4 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B33; }
if ((($l5 < 1))) { goto B37; }
namespace\f64(($l4 + 608) & 0xFFFFFFFF);
B37:
namespace\__store24($l0 + 8, 0, 27, 1050735);
goto B32;
B33:
if (((F273::run(($l4 + 608) & 0xFFFFFFFF)) & 1)) { goto B48; }
if ((($l5 < 1))) { goto B52; }
namespace\f64(($l4 + 608) & 0xFFFFFFFF);
B52:
namespace\__store24($l0 + 8, 0, 29, 1088203);
goto B32;
B48:
if ((((16777216 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B65; }
$l8 = ($l0 + 16) & 0xFFFFFFFF;
$l9 = ($l0 + 8) & 0xFFFFFFFF;
$l6 = 5;
$l10 = (((5 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN))) ? $l7 : 5;
$l11 = (($l5 < -6917529027641081856)) ? (($l4 + 608) & 0xFFFFFFFF) : $l2;
$l2 = ($l11 + 5) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === $l6))) { goto B64; }
if ((((namespace\__loadI328U($l2)) === 44))) { goto B63; }
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
continue 1;
}
B65:
if ((($l5 < 1))) { goto B86; }
namespace\f64(($l4 + 608) & 0xFFFFFFFF);
B86:
namespace\__store24($l0 + 8, 0, 33, 1051606);
goto B32;
B64:
if ((($l5 < 1))) { goto B97; }
namespace\f64(($l4 + 608) & 0xFFFFFFFF);
B97:
namespace\__store24($l0 + 8, 0, 41, 1053598);
goto B32;
B63:
namespace\__storeI64($l4 + 304, $l7);
namespace\__storeI32($l4 + 300, 0);
namespace\__storeI32($l4 + 296, $l11);
namespace\__storeI64($l4 + 312, (($l5 === 0)) ? 0 : -5764607523034234880);
namespace\f574(($l4 + 120) & 0xFFFFFFFF, ($l4 + 296) & 0xFFFFFFFF, 5, $l6, 0, 3903768239);
$l10 = (namespace\__loadI64($l4 + 120));
namespace\__storeI64($l4 + 584, $l10);
$l5 = (namespace\__loadI64($l4 + 136));
namespace\__storeI64($l4 + 600, $l5);
$l7 = (namespace\__loadI64($l4 + 128));
namespace\__storeI64($l4 + 592, $l7);
namespace\__storeI64($l4 + 336, $l5);
namespace\__storeI64($l4 + 320, $l10);
namespace\__storeI64($l4 + 328, $l7);
if ((($l5 > 0))) { goto B126; }
if ((($l5 !== -5764607523034234880))) { goto B125; }
B126:
namespace\f115(($l4 + 320) & 0xFFFFFFFF);
B125:
if ((($l5 < 1))) { goto B134; }
namespace\f64(($l4 + 584) & 0xFFFFFFFF);
B134:
F284::run(($l4 + 96) & 0xFFFFFFFF, ($l4 + 320) & 0xFFFFFFFF);
namespace\__storeI64($l4 + 576, (namespace\__loadI64($l4 + 112)));
namespace\__storeI64($l4 + 568, (namespace\__loadI64($l4 + 104)));
namespace\__storeI64($l4 + 560, (namespace\__loadI64($l4 + 96)));
if ((((namespace\__loadI64($l4 + 336)) < 1))) { goto B146; }
namespace\f64(($l4 + 320) & 0xFFFFFFFF);
B146:
$l12 = 0;
namespace\__storeI32($l4 + 276, 0);
$l5 = 0;
$l10 = (namespace\__loadI64($l4 + 624));
namespace\__storeI64($l4 + 288, (($l10 === 0)) ? 0 : -5764607523034234880);
$t27 = namespace\__loadI32($l4 + 608);
$l2 = (int)(($l10 < -6917529027641081856));
namespace\__storeI32($l4 + 272, ($l2) ? (($l4 + 608) & 0xFFFFFFFF) : $t27);
$t28 = namespace\__loadI64($l4 + 616);
$l10 = ($l2) ? (((($l10 >> 56) & 255)) & 31) : $t28;
namespace\__storeI64($l4 + 280, $l10);
namespace\f574(($l4 + 72) & 0xFFFFFFFF, ($l4 + 272) & 0xFFFFFFFF, (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1)), $l10, 1, 3903768239);
namespace\__store24($l4 + 512, 0, 10, 1055124);
$l13 = (namespace\__loadI64($l4 + 88));
namespace\__storeI64($l4 + 552, $l13);
$l14 = (namespace\__loadI64($l4 + 80));
namespace\__storeI64($l4 + 544, $l14);
namespace\__storeI32($l4 + 540, (namespace\__loadI32($l4 + 76)));
$l15 = (namespace\__loadI32($l4 + 72));
namespace\__storeI32($l4 + 536, $l15);
F1407::run(($l4 + 488) & 0xFFFFFFFF, ($l4 + 560) & 0xFFFFFFFF, 59);
if ((((namespace\__loadI64($l4 + 576)) < 1))) { goto B181; }
namespace\f64(($l4 + 560) & 0xFFFFFFFF);
B181:
$l16 = (namespace\__loadI32($l4 + 488));
$l7 = (namespace\__loadI64($l4 + 496));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l2 = ($l16 + (namespace\__mul32((($l5 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === $l5))) { goto B194; }
namespace\f65(($l4 + 48) & 0xFFFFFFFF, $l2);
$l6 = (namespace\__loadI64($l4 + 64));
namespace\__storeI64($l4 + 480, $l6);
$l10 = (namespace\__loadI64($l4 + 56));
namespace\__storeI64($l4 + 472, $l10);
namespace\__storeI32($l4 + 468, (namespace\__loadI32($l4 + 52)));
$l11 = (namespace\__loadI32($l4 + 48));
namespace\__storeI32($l4 + 464, $l11);
$l17 = (int)(($l6 < -6917529027641081856));
$l10 = ($l17) ? (((($l6 >> 56) & 255)) & 31) : $l10;
if (((((int)(($l5 === 0))) === 0))) { goto B215; }
if ((($l10 === 0))) { goto B214; }
if ((((namespace\__loadI64($l4 + 528)) < 1))) { goto B220; }
namespace\f64(($l4 + 512) & 0xFFFFFFFF);
B220:
namespace\__storeI64($l4 + 528, (namespace\__loadI64($l4 + 480)));
namespace\__storeI64($l4 + 520, (namespace\__loadI64($l4 + 472)));
namespace\__storeI64($l4 + 512, (namespace\__loadI64($l4 + 464)));
goto B213;
B215:
if ((($l10 !== 6))) { goto B234; }
$l12 = ((int)(((namespace\f21(($l17) ? (($l4 + 464) & 0xFFFFFFFF) : $l11, 1088884, 6)) === 0))) | $l12;
B234:
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
if ((($l6 < 1))) { continue 2; }
namespace\f64(($l4 + 464) & 0xFFFFFFFF);
continue 2;
B214:
if ((($l6 < 1))) { goto B213; }
namespace\f64(($l4 + 464) & 0xFFFFFFFF);
B213:
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l2 = ($l2 + 24) & 0xFFFFFFFF;
continue 1;
}
B194:
break;
}
$t53 = namespace\__loadI64($l4 + 504);
namespace\f315($l16, $l7, $t53);
if (($l12 & 1)) { goto B262; }
$l2 = (int)(($l13 < -6917529027641081856));
$l10 = ($l2) ? (((($l13 >> 56) & 255)) & 31) : $l14;
namespace\f93(($l4 + 168) & 0xFFFFFFFF, $l10);
$l11 = ($l2) ? (($l4 + 536) & 0xFFFFFFFF) : $l15;
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l5 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B270; }
$l6 = 1;
$l17 = ($l11 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l2 = (namespace\__loadI328U($l17));
if ((($l2 !== 37))) { goto B276; }
$l2 = 37;
$l7 = (\is_int($v64 = $l5 + 2) ? $v64 : namespace\__add64($l5, 2));
if ((!(($l7 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B276; }
$l17 = (F1408::run((namespace\__loadI328U((($l17 + 1) & 0xFFFFFFFF)))));
$l16 = (F1408::run((namespace\__loadI328U((($l11 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF)))));
if (((namespace\__s32(($l17 | $l16)) < namespace\__s32(0)))) { goto B276; }
$l2 = $l16 | (($l17 << (4 & 31)) & 0xFFFFFFFF);
$l6 = 3;
B276:
namespace\f95(($l4 + 168) & 0xFFFFFFFF, $l2);
$l5 = (\is_int($v64 = $l6 + $l5) ? $v64 : namespace\__add64($l6, $l5));
continue 1;
}
B270:
$l6 = (namespace\__loadI64($l4 + 184));
$l5 = (namespace\__loadI64($l4 + 176));
$l2 = (namespace\__loadI32($l4 + 172));
$l11 = (namespace\__loadI32($l4 + 168));
if ((((namespace\__loadI64($l4 + 624)) < 1))) { goto B260; }
goto B261;
B262:
$l7 = (($l13 < -6917529027641081856)) ? (((($l13 >> 56) & 255)) & 31) : $l14;
namespace\f93(($l4 + 168) & 0xFFFFFFFF, namespace\__add64((namespace\__shru64(((\is_int($v64 = $l7 * 3) ? $v64 : namespace\__mul64($l7, 3))), 2)), 4));
namespace\f73(($l4 + 24) & 0xFFFFFFFF, 0, 0, 0, 4, 256, 0, 3845529395);
namespace\__storeI64($l4 + 640, 0);
namespace\__storeI32($l4 + 636, 0);
namespace\__storeI64($l4 + 648, (namespace\__loadI64($l4 + 40)));
namespace\__storeI6432($l4 + 632, (namespace\__loadI64($l4 + 24)));
$l2 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 !== 256))) { goto B327; }
$l5 = 0;
$l6 = (namespace\__loadI64($l4 + 640));
$l11 = (namespace\__loadI32($l4 + 632));
$l18 = (($l13 < -6917529027641081856)) ? (($l4 + 536) & 0xFFFFFFFF) : $l15;
$l2 = $l18;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l10 = (\is_int($v64 = $l5 + 4) ? $v64 : namespace\__add64($l5, 4));
if (((($l7 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B343; }
$l17 = (namespace\__loadI328U($l2));
if ((!(($l17 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B337; }
$l16 = (namespace\__loadI328U((($l2 + 1) & 0xFFFFFFFF)));
if ((!(($l16 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B338; }
$l12 = (namespace\__loadI328U((($l2 + 2) & 0xFFFFFFFF)));
if ((!(($l12 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B339; }
$l15 = (namespace\__loadI328U((($l2 + 3) & 0xFFFFFFFF)));
if ((!(($l15 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B340; }
$l16 = (namespace\__loadI32((($l11 + (($l16 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l17 = (namespace\__loadI32((($l11 + (($l17 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l12 = (namespace\__loadI32((($l11 + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l15 = (namespace\__loadI32((($l11 + (($l15 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if (((((($l16 | $l17) | $l12) | $l15) <= 63))) { goto B365; }
if (((((int)(((namespace\__loadI64($l4 + 648)) === 0))) === 0))) { goto B342; }
goto B341;
B365:
$t91 = (($l16 << (12 & 31)) & 0xFFFFFFFF) | (($l17 << (18 & 31)) & 0xFFFFFFFF);
$l17 = ($l12 << (6 & 31)) & 0xFFFFFFFF;
$l16 = $t91 | $l17;
namespace\f95(($l4 + 168) & 0xFFFFFFFF, $l16 >> (16 & 31));
namespace\f95(($l4 + 168) & 0xFFFFFFFF, $l16 >> (8 & 31));
namespace\f95(($l4 + 168) & 0xFFFFFFFF, $l15 | $l17);
$l2 = ($l2 + 4) & 0xFFFFFFFF;
$l5 = $l10;
continue 1;
}
B343:
if ((((namespace\__loadI64($l4 + 648)) === 0))) { goto B341; }
B342:
namespace\f80($l11);
B341:
$l6 = ((($l5 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN))) ? $l7 : $l5;
$l2 = 0;
$l12 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l15 = $l2;
$l16 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l2 = ($l18 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === $l5))) { goto B409; }
$l17 = (namespace\__loadI328U($l2));
$l11 = ($l17 + 4294967287) & 0xFFFFFFFF;
if ((($l11 > 23))) { goto B408; }
if ((((((1 << ($l11 & 31)) & 0xFFFFFFFF) & 8388627) === 0))) { goto B408; }
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l2 = ($l2 + 1) & 0xFFFFFFFF;
continue 1;
}
B409:
$l6 = (namespace\__loadI64($l4 + 184));
$l5 = (namespace\__loadI64($l4 + 176));
$l2 = (namespace\__loadI32($l4 + 172));
$l11 = (namespace\__loadI32($l4 + 168));
if ((((namespace\__loadI64($l4 + 624)) >= 1))) { goto B261; }
goto B260;
B408:
if ((($l17 !== 61))) { goto B439; }
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l16 = 1;
continue 1;
B439:
break;
}
if (((($l16 & 1) === 0))) { goto B450; }
$l5 = 34;
$l2 = 1057314;
if (((((int)(((namespace\__loadI64($l4 + 184)) === 0))) === 0))) { goto B449; }
goto B259;
B450:
$l2 = (F1409::run($l17));
if (((($l2 >= 0x80000000 ? $l2 - 0x100000000 : $l2) > namespace\__s32(4294967295)))) { goto B448; }
$l5 = 24;
$l2 = 1053949;
if ((((namespace\__loadI64($l4 + 184)) === 0))) { goto B259; }
B449:
namespace\f80((namespace\__loadI6432U($l4 + 168)));
goto B259;
B448:
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l12 = $l2 | (($l12 << (6 & 31)) & 0xFFFFFFFF);
$l2 = ($l15 + 6) & 0xFFFFFFFF;
if ((($l2 < 8))) { continue 1; }
$l2 = ($l15 + 4294967294) & 0xFFFFFFFF;
namespace\f95(($l4 + 168) & 0xFFFFFFFF, $l12 >> ($l2 & 31));
continue 1;
}
B340:
namespace\f48(1922764697, 76);
namespace\__trap();
B339:
namespace\f48(1922764697, 67);
namespace\__trap();
B338:
namespace\f48(1922764697, 58);
namespace\__trap();
B337:
namespace\f48(1922764697, 51);
namespace\__trap();
B327:
$l11 = (F1409::run($l2));
namespace\__storeI32((namespace\f69(($l4 + 632) & 0xFFFFFFFF, 4, 3845529395)), ((($l11 >= 0x80000000 ? $l11 - 0x100000000 : $l11) < namespace\__s32(0))) ? 64 : $l11);
$l2 = ($l2 + 1) & 0xFFFFFFFF;
continue 1;
}
B261:
namespace\f64(($l4 + 608) & 0xFFFFFFFF);
B260:
$t117 = (namespace\f63(1221080, ($l4 + 512) & 0xFFFFFFFF));
if ($t117 === 0) { goto B525; } elseif ($t117 === 1) { goto B524; } elseif ($t117 === 2) { goto B524; } elseif ($t117 === 3) { goto B523; } elseif ($t117 === 4) { goto B523; } elseif ($t117 === 5) { goto B522; } elseif ($t117 === 6) { goto B520; } elseif ($t117 === 7) { goto B518; } elseif ($t117 === 8) { goto B519; } elseif ($t117 === 9) { goto B517; } elseif ($t117 === 10) { goto B516; } elseif ($t117 === 11) { goto B515; } elseif ($t117 === 12) { goto B514; } elseif ($t117 === 13) { goto B513; } elseif ($t117 === 14) { goto B512; } else { goto B511; }
B525:
$l2 = (($l5 === 0)) ? 1299584 : $l11;
F1410::run(($l4 + 168) & 0xFFFFFFFF, $l1, $l2, $l5, $l3);
if (((namespace\__loadI328U($l4 + 168)))) { goto B521; }
namespace\__copy($__bloodpdfEngineM, ($l4 + 344) & 0xFFFFFFFF, ($l4 + 176) & 0xFFFFFFFF, 96);
goto B506;
B524:
$l2 = (($l5 === 0)) ? 1299584 : $l11;
F1411::run(($l4 + 168) & 0xFFFFFFFF, $l1, $l2, $l5);
if (((namespace\__loadI328U($l4 + 168)))) { goto B521; }
namespace\__copy($__bloodpdfEngineM, ($l4 + 344) & 0xFFFFFFFF, ($l4 + 176) & 0xFFFFFFFF, 96);
goto B506;
B523:
$l2 = (($l5 === 0)) ? 1299584 : $l11;
F1412::run(($l4 + 168) & 0xFFFFFFFF, $l1, $l2, $l5);
if (((namespace\__loadI328U($l4 + 168)))) { goto B521; }
namespace\__copy($__bloodpdfEngineM, ($l4 + 344) & 0xFFFFFFFF, ($l4 + 176) & 0xFFFFFFFF, 96);
goto B506;
B522:
$l2 = (($l5 === 0)) ? 1299584 : $l11;
F1413::run(($l4 + 168) & 0xFFFFFFFF, $l1, $l2, $l5);
if (((namespace\__loadI328U($l4 + 168)))) { goto B521; }
namespace\__copy($__bloodpdfEngineM, ($l4 + 344) & 0xFFFFFFFF, ($l4 + 176) & 0xFFFFFFFF, 96);
goto B506;
B521:
$l10 = (namespace\__loadI64($l4 + 184));
$l17 = (namespace\__loadI32($l4 + 180));
$l16 = (namespace\__loadI32($l4 + 176));
$l7 = (namespace\__loadI64($l4 + 192));
namespace\__storeI64($l4 + 456, $l7);
namespace\__storeI64($l4 + 448, $l10);
namespace\__storeI32($l4 + 444, $l17);
namespace\__storeI32($l4 + 440, $l16);
if (((((F1414::run($l2, $l5)) & 1) === 0))) { goto B575; }
if ((($l7 < 1))) { goto B579; }
namespace\f64(($l4 + 440) & 0xFFFFFFFF);
B579:
F1415::run(($l4 + 168) & 0xFFFFFFFF, $l1, $l2, $l5, $l3);
$l2 = ($l4 + 176) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l4 + 168)))) { goto B574; }
namespace\__copy($__bloodpdfEngineM, ($l4 + 344) & 0xFFFFFFFF, $l2, 96);
goto B506;
B575:
if ((($l6 === 0))) { goto B592; }
namespace\f80($l11);
B592:
if ((((namespace\__loadI64($l4 + 528)) < 1))) { goto B597; }
namespace\f64(($l4 + 512) & 0xFFFFFFFF);
B597:
namespace\__storeI64($l9 + 16, (namespace\__loadI64($l4 + 456)));
namespace\__storeI64($l9 + 8, (namespace\__loadI64($l4 + 448)));
namespace\__storeI64($l9, (namespace\__loadI64($l4 + 440)));
goto B32;
B574:
namespace\__storeI64($l9 + 16, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l9 + 8, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l9, (namespace\__loadI64($l2)));
if ((($l6 === 0))) { goto B617; }
namespace\f80($l11);
B617:
$l2 = 1;
if ((((namespace\__loadI64($l4 + 528)) < 1))) { goto B31; }
namespace\f64(($l4 + 512) & 0xFFFFFFFF);
goto B31;
B520:
if ((((namespace\__loadI64($l4 + 528)) < 1))) { goto B507; }
goto B508;
B519:
if ((((namespace\__loadI64($l4 + 528)) < 1))) { goto B509; }
goto B510;
B518:
if ((((namespace\__loadI64($l4 + 528)) >= 1))) { goto B508; }
goto B507;
B517:
if ((((namespace\__loadI64($l4 + 528)) >= 1))) { goto B510; }
goto B509;
B516:
if ((((namespace\__loadI64($l4 + 528)) >= 1))) { goto B510; }
goto B509;
B515:
if ((((namespace\__loadI64($l4 + 528)) >= 1))) { goto B510; }
goto B509;
B514:
if ((((namespace\__loadI64($l4 + 528)) >= 1))) { goto B510; }
goto B509;
B513:
if ((((namespace\__loadI64($l4 + 528)) >= 1))) { goto B510; }
goto B509;
B512:
if ((((namespace\__loadI64($l4 + 528)) >= 1))) { goto B510; }
goto B509;
B511:
$l17 = (($l5 === 0)) ? 1299584 : $l11;
if (((((F1414::run($l17, $l5)) & 1) === 0))) { goto B674; }
if ((((namespace\__loadI64($l4 + 528)) < 1))) { goto B679; }
namespace\f64(($l4 + 512) & 0xFFFFFFFF);
B679:
F1415::run(($l4 + 168) & 0xFFFFFFFF, $l1, $l17, $l5, $l3);
$l2 = ($l4 + 176) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l4 + 168)))) { goto B687; }
namespace\__copy($__bloodpdfEngineM, $l8, $l2, 96);
if ((($l6 === 0))) { goto B692; }
namespace\f80($l11);
B692:
$l2 = 0;
namespace\__storeI328($l9, 0);
goto B31;
B687:
namespace\__storeI64($l9 + 16, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l9 + 8, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l9, (namespace\__loadI64($l2)));
$l2 = 1;
if ((($l6 === 0))) { goto B31; }
namespace\f80($l11);
goto B31;
B674:
namespace\__storeI328($l0 + 8, 3);
namespace\__storeI64($l8, (namespace\__loadI64($l4 + 512)));
namespace\__storeI64($l8 + 8, (namespace\__loadI64($l4 + 520)));
namespace\__storeI64($l8 + 16, (namespace\__loadI64($l4 + 528)));
namespace\__storeI64($l0 + 56, $l6);
namespace\__storeI64($l0 + 48, $l5);
namespace\__storeI32($l0 + 44, $l2);
namespace\__storeI32($l0 + 40, $l11);
$l2 = 0;
goto B31;
B510:
namespace\f64(($l4 + 512) & 0xFFFFFFFF);
B509:
namespace\__storeI64($l0 + 32, $l6);
namespace\__storeI64($l0 + 24, $l5);
namespace\__storeI32($l0 + 20, $l2);
namespace\__storeI32($l0 + 16, $l11);
namespace\__storeI328($l0 + 8, 2);
$l2 = 0;
goto B31;
B508:
namespace\f64(($l4 + 512) & 0xFFFFFFFF);
B507:
F706::run($l4, (($l5 === 0)) ? 1299584 : $l11, $l5);
$l2 = (namespace\__loadI32($l4));
$l17 = (namespace\__loadI32($l4 + 4));
$l5 = (namespace\__loadI64($l4 + 8));
namespace\__storeI64($l0 + 32, (namespace\__loadI64($l4 + 16)));
namespace\__storeI64($l0 + 24, $l5);
namespace\__storeI32($l0 + 20, $l17);
namespace\__storeI32($l0 + 16, $l2);
if ((($l6 === 0))) { goto B751; }
namespace\f80($l11);
B751:
namespace\__storeI328($l9, 1);
$l2 = 0;
goto B31;
B506:
if ((($l6 === 0))) { goto B760; }
namespace\f80($l11);
B760:
if ((((namespace\__loadI64($l4 + 528)) < 1))) { goto B765; }
namespace\f64(($l4 + 512) & 0xFFFFFFFF);
B765:
$l2 = 0;
namespace\__storeI328($l9, 0);
namespace\__copy($__bloodpdfEngineM, $l8, ($l4 + 344) & 0xFFFFFFFF, 96);
goto B31;
B259:
namespace\__store24($l0 + 8, 0, $l5, $l2);
if ((((namespace\__loadI64($l4 + 528)) < 1))) { goto B780; }
namespace\f64(($l4 + 512) & 0xFFFFFFFF);
B780:
$l2 = 1;
if ((((namespace\__loadI64($l4 + 624)) < 1))) { goto B31; }
namespace\f64(($l4 + 608) & 0xFFFFFFFF);
goto B31;
B32:
$l2 = 1;
B31:
namespace\__storeI328($l0, $l2);
$__bloodpdfEngineG0 = ($l4 + 656) & 0xFFFFFFFF;
}
}
