<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1060 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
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
$l4 = ($__bloodpdfEngineG0 - 656) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
namespace\f968(($l4 + 312) & 0xFFFFFFFF, $l1);
$l5 = (namespace\__loadI64($l4 + 328));
$l6 = (namespace\__loadI32($l4 + 312));
$l7 = (namespace\__loadI64($l4 + 320));
if (((((int)(($l7 === 0))) === 0))) { goto B28; }
namespace\f315($l6, 0, $l5);
goto B27;
B28:
$l8 = ((($l4 + 160) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l9 = ((($l4 + 192) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l10 = ((($l4 + 224) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
namespace\__storeI328($l4 + 624, 0);
$l11 = 400;
$l12 = 0;
$l13 = 0;
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l15 = ((($l7 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN))) ? $l12 : $l7;
$l1 = ($l6 + (namespace\__mul32((($l12 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l15 === $l12))) { goto B54; }
$l16 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l4 + 304, $l16);
namespace\__storeI64($l4 + 296, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l4 + 288, (namespace\__loadI64($l1)));
if ((($l16 > 0))) { goto B65; }
if ((($l16 !== -5764607523034234880))) { goto B64; }
B65:
namespace\f115(($l4 + 288) & 0xFFFFFFFF);
B64:
namespace\__storeI64($l4 + 616, (namespace\__loadI64($l4 + 304)));
namespace\__storeI64($l4 + 608, (namespace\__loadI64($l4 + 296)));
namespace\__storeI64($l4 + 600, (namespace\__loadI64($l4 + 288)));
F284::run(($l4 + 136) & 0xFFFFFFFF, ($l4 + 288) & 0xFFFFFFFF);
$l16 = (namespace\__loadI64($l4 + 152));
namespace\__storeI64($l4 + 592, $l16);
$l17 = (namespace\__loadI64($l4 + 144));
namespace\__storeI64($l4 + 584, $l17);
namespace\__storeI32($l4 + 580, (namespace\__loadI32($l4 + 140)));
$l18 = (namespace\__loadI32($l4 + 136));
namespace\__storeI32($l4 + 576, $l18);
$l19 = (int)(($l16 < -6917529027641081856));
$l17 = namespace\__add64((($l19) ? (((($l16 >> 56) & 255)) & 31) : $l17), -6);
if ((((4 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B91; }
$l18 = ($l19) ? (($l4 + 576) & 0xFFFFFFFF) : $l18;
$t18 = ($l17 & 0xFFFFFFFF);
if ($t18 === 0) { goto B100; } elseif ($t18 === 1) { goto B99; } elseif ($t18 === 2) { goto B91; } elseif ($t18 === 3) { goto B91; } elseif ($t18 === 4) { goto B97; } else { goto B100; }
B100:
if (((namespace\f21($l18, 1060700, 6)))) { goto B98; }
if ((($l16 < 1))) { goto B107; }
namespace\f64(($l4 + 576) & 0xFFFFFFFF);
B107:
$l14 = 1;
if ((((namespace\__loadI64($l4 + 616)) < 1))) { goto B48; }
goto B49;
B99:
if (((namespace\f21($l18, 1057912, 7)))) { goto B91; }
if ((($l16 < 1))) { goto B121; }
namespace\f64(($l4 + 576) & 0xFFFFFFFF);
B121:
$l14 = 2;
if ((((namespace\__loadI64($l4 + 616)) >= 1))) { goto B49; }
goto B48;
B98:
if (((namespace\f21($l18, 1056127, 6)))) { goto B91; }
if ((($l16 < 1))) { goto B135; }
namespace\f64(($l4 + 576) & 0xFFFFFFFF);
B135:
if ((((namespace\__loadI64($l4 + 616)) < 1))) { goto B52; }
goto B53;
B97:
if (((namespace\f21($l18, 1052883, 10)))) { goto B91; }
if ((($l16 < 1))) { goto B148; }
namespace\f64(($l4 + 576) & 0xFFFFFFFF);
B148:
if ((((namespace\__loadI64($l4 + 616)) < 1))) { goto B153; }
namespace\f64(($l4 + 600) & 0xFFFFFFFF);
B153:
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : namespace\__add64($l12, 1));
$l13 = 1;
continue 2;
B91:
if (((((namespace\f341(1219600, ($l4 + 576) & 0xFFFFFFFF)) & 1) === 0))) { goto B163; }
if ((((namespace\__loadI64($l4 + 616)) < 1))) { goto B167; }
namespace\f64(($l4 + 600) & 0xFFFFFFFF);
B167:
$l11 = (F1061::run(($l4 + 576) & 0xFFFFFFFF, $l3));
if ((((namespace\__loadI64($l4 + 592)) < 1))) { goto B48; }
namespace\f64(($l4 + 576) & 0xFFFFFFFF);
goto B48;
B163:
$l16 = (namespace\__loadI64($l4 + 592));
$t47 = namespace\__loadI64($l4 + 584);
$l18 = (int)(($l16 < -6917529027641081856));
if ((((($l18) ? (((($l16 >> 56) & 255)) & 31) : $t47) !== 6))) { goto B183; }
$t49 = namespace\__loadI32($l4 + 576);
if ((((namespace\f21(($l18) ? (($l4 + 576) & 0xFFFFFFFF) : $t49, 1056127, 6)) === 0))) { goto B182; }
B183:
namespace\__store24($l4 + 384, 0, 118, 1085930);
$l18 = (namespace\f341(($l4 + 384) & 0xFFFFFFFF, ($l4 + 576) & 0xFFFFFFFF));
if ((((namespace\__loadI64($l4 + 592)) < 1))) { goto B201; }
namespace\f64(($l4 + 576) & 0xFFFFFFFF);
B201:
if (((($l18 & 1) === 0))) { goto B181; }
if ((((namespace\__loadI64($l4 + 616)) >= 1))) { goto B53; }
goto B52;
B182:
if ((($l16 < 1))) { goto B181; }
namespace\f64(($l4 + 576) & 0xFFFFFFFF);
B181:
F1062::run(($l4 + 552) & 0xFFFFFFFF, ($l4 + 600) & 0xFFFFFFFF, 47);
if ((((namespace\__loadI64($l4 + 616)) < 1))) { goto B219; }
namespace\f64(($l4 + 600) & 0xFFFFFFFF);
B219:
$l16 = (namespace\__loadI64($l4 + 560));
if ((($l16 === 0))) { goto B228; }
$l1 = (namespace\__loadI32($l4 + 552));
namespace\f65(($l4 + 112) & 0xFFFFFFFF, $l1);
namespace\__storeI64($l4 + 544, (namespace\__loadI64($l4 + 128)));
namespace\__storeI64($l4 + 536, (namespace\__loadI64($l4 + 120)));
namespace\__storeI64($l4 + 528, (namespace\__loadI64($l4 + 112)));
F1063::run(($l4 + 96) & 0xFFFFFFFF, ($l4 + 528) & 0xFFFFFFFF, $l2);
$l15 = (namespace\__loadI64($l4 + 104));
$l17 = (namespace\__loadI64($l4 + 96));
if ((((namespace\__loadI64($l4 + 544)) < 1))) { goto B247; }
namespace\f64(($l4 + 528) & 0xFFFFFFFF);
B247:
if ((($l17 !== 1))) { goto B256; }
if ((($l16 === 1))) { goto B260; }
namespace\f65(($l4 + 72) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF);
$l17 = (namespace\__loadI64($l4 + 88));
namespace\__storeI64($l4 + 520, $l17);
$l20 = (namespace\__loadI64($l4 + 80));
namespace\__storeI64($l4 + 512, $l20);
namespace\__storeI64($l4 + 504, (namespace\__loadI64($l4 + 72)));
$t76 = namespace\__loadI64($l4 + 568);
namespace\f315($l1, $l16, $t76);
if (((((($l17 < -6917529027641081856)) ? (((($l17 >> 56) & 255)) & 31) : $l20) === 0))) { goto B259; }
namespace\__storeI64($l4 + 264, (namespace\__loadI64($l4 + 504)));
namespace\__storeI64($l4 + 272, (namespace\__loadI64($l4 + 512)));
$l16 = (namespace\__loadI64($l4 + 520));
namespace\__storeI64($l4 + 280, $l16);
namespace\__storeI328($l4 + 624, 1);
namespace\__storeI64($l4 + 648, $l16);
namespace\__storeI64($l4 + 625, (namespace\__loadI64($l4 + 257)));
namespace\__storeI64($l4 + 633, (namespace\__loadI64($l4 + 265)));
namespace\__storeI64($l4 + 641, (namespace\__loadI64($l4 + 273)));
$l17 = (\is_int($v64 = $l12 + 1) ? $v64 : namespace\__add64($l12, 1));
goto B253;
B260:
$t84 = namespace\__loadI64($l4 + 568);
namespace\f315($l1, 1, $t84);
$l17 = (\is_int($v64 = $l12 + 1) ? $v64 : namespace\__add64($l12, 1));
if ((!(($l17 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B253; }
$l1 = ($l6 + (namespace\__mul32((($l17 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l16 = (namespace\__loadI64($l1 + 16));
$t87 = namespace\__loadI64($l1 + 8);
$l18 = (int)(($l16 < -6917529027641081856));
$l16 = ($l18) ? (((($l16 >> 56) & 255)) & 31) : $t87;
if ((($l16 !== 1))) { goto B299; }
$t89 = namespace\__loadI32($l1);
if ((((namespace\__loadI328U((($l18) ? $l1 : $t89))) === 47))) { goto B255; }
B299:
if (((((namespace\f66($l1, 1233720)) & 1) === 0))) { goto B253; }
namespace\f67(($l4 + 48) & 0xFFFFFFFF, $l1, 1, $l16);
namespace\__storeI64($l4 + 376, (namespace\__loadI64($l4 + 64)));
namespace\__storeI64($l4 + 368, (namespace\__loadI64($l4 + 56)));
namespace\__storeI64($l4 + 360, (namespace\__loadI64($l4 + 48)));
namespace\f65(($l4 + 24) & 0xFFFFFFFF, ($l4 + 360) & 0xFFFFFFFF);
$l16 = (namespace\__loadI64($l4 + 40));
namespace\__storeI64($l4 + 496, $l16);
$l17 = (namespace\__loadI64($l4 + 32));
namespace\__storeI64($l4 + 488, $l17);
namespace\__storeI64($l4 + 480, (namespace\__loadI64($l4 + 24)));
if ((((namespace\__loadI64($l4 + 376)) < 1))) { goto B332; }
namespace\f64(($l4 + 360) & 0xFFFFFFFF);
B332:
if (((((($l16 < -6917529027641081856)) ? (((($l16 >> 56) & 255)) & 31) : $l17) === 0))) { goto B254; }
namespace\__storeI64($l4 + 264, (namespace\__loadI64($l4 + 480)));
namespace\__storeI64($l4 + 272, (namespace\__loadI64($l4 + 488)));
$l16 = (namespace\__loadI64($l4 + 496));
namespace\__storeI64($l4 + 280, $l16);
namespace\__storeI328($l4 + 624, 1);
namespace\__storeI64($l4 + 648, $l16);
namespace\__storeI64($l4 + 625, (namespace\__loadI64($l4 + 257)));
namespace\__storeI64($l4 + 633, (namespace\__loadI64($l4 + 265)));
namespace\__storeI64($l4 + 641, (namespace\__loadI64($l4 + 273)));
$l17 = (\is_int($v64 = $l12 + 2) ? $v64 : namespace\__add64($l12, 2));
goto B253;
B259:
if ((($l17 < 1))) { goto B358; }
namespace\f64(($l4 + 504) & 0xFFFFFFFF);
B358:
$l16 = (\is_int($v64 = $l12 + 1) ? $v64 : namespace\__add64($l12, 1));
if ((!(($l16 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B54; }
$l1 = ($l6 + (namespace\__mul32((($l16 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
namespace\__storeI64($l10 + 16, (namespace\__loadI64($l1 + 16)));
namespace\__storeI64($l10 + 8, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l10, (namespace\__loadI64($l1)));
$l16 = (namespace\__loadI64($l4 + 248));
if ((($l16 > 0))) { goto B374; }
if ((($l16 !== -5764607523034234880))) { goto B373; }
B374:
namespace\f115($l10);
B373:
namespace\__storeI328($l4 + 224, 1);
namespace\__storeI64($l4 + 632, (namespace\__loadI64($l4 + 232)));
namespace\__storeI64($l4 + 640, (namespace\__loadI64($l4 + 240)));
namespace\__storeI64($l4 + 648, (namespace\__loadI64($l4 + 248)));
namespace\__storeI64($l4 + 624, (namespace\__loadI64($l4 + 224)));
$l17 = (\is_int($v64 = $l12 + 2) ? $v64 : namespace\__add64($l12, 2));
goto B253;
B256:
$t121 = namespace\__loadI64($l4 + 568);
namespace\f315($l1, $l16, $t121);
goto B54;
B255:
$l16 = (\is_int($v64 = $l12 + 2) ? $v64 : namespace\__add64($l12, 2));
if ((!(($l16 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B54; }
$l1 = ($l6 + (namespace\__mul32((($l16 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
namespace\__storeI64($l9 + 16, (namespace\__loadI64($l1 + 16)));
namespace\__storeI64($l9 + 8, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l9, (namespace\__loadI64($l1)));
$l16 = (namespace\__loadI64($l4 + 216));
if ((($l16 > 0))) { goto B411; }
if ((($l16 !== -5764607523034234880))) { goto B410; }
B411:
namespace\f115($l9);
B410:
namespace\__storeI328($l4 + 192, 1);
namespace\__storeI64($l4 + 632, (namespace\__loadI64($l4 + 200)));
namespace\__storeI64($l4 + 640, (namespace\__loadI64($l4 + 208)));
namespace\__storeI64($l4 + 648, (namespace\__loadI64($l4 + 216)));
namespace\__storeI64($l4 + 624, (namespace\__loadI64($l4 + 192)));
$l17 = (\is_int($v64 = $l12 + 3) ? $v64 : namespace\__add64($l12, 3));
goto B253;
B254:
if ((($l16 < 1))) { goto B433; }
namespace\f64(($l4 + 480) & 0xFFFFFFFF);
B433:
$l16 = (\is_int($v64 = $l12 + 2) ? $v64 : namespace\__add64($l12, 2));
if ((!(($l16 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B54; }
$l1 = ($l6 + (namespace\__mul32((($l16 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
namespace\__storeI64($l8 + 16, (namespace\__loadI64($l1 + 16)));
namespace\__storeI64($l8 + 8, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l8, (namespace\__loadI64($l1)));
$l16 = (namespace\__loadI64($l4 + 184));
if ((($l16 > 0))) { goto B449; }
if ((($l16 !== -5764607523034234880))) { goto B448; }
B449:
namespace\f115($l8);
B448:
namespace\__storeI328($l4 + 160, 1);
namespace\__storeI64($l4 + 632, (namespace\__loadI64($l4 + 168)));
namespace\__storeI64($l4 + 640, (namespace\__loadI64($l4 + 176)));
namespace\__storeI64($l4 + 648, (namespace\__loadI64($l4 + 184)));
namespace\__storeI64($l4 + 624, (namespace\__loadI64($l4 + 160)));
$l17 = (\is_int($v64 = $l12 + 3) ? $v64 : namespace\__add64($l12, 3));
B253:
if ((!(($l17 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B471; }
namespace\__zero24($l4 + 456);
$l18 = namespace\__mul32((($l17 & 0xFFFFFFFF)), 24);
$l12 = $l17;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === $l12))) { goto B470; }
if ((!(($l17 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B483; }
namespace\f95(($l4 + 456) & 0xFFFFFFFF, 32);
B483:
$l1 = ($l6 + $l18) & 0xFFFFFFFF;
$t148 = namespace\__loadI32($l1);
$l16 = (namespace\__loadI64((($l1 + 16) & 0xFFFFFFFF)));
$l19 = (int)(($l16 < -6917529027641081856));
$t150 = namespace\__loadI64((($l1 + 8) & 0xFFFFFFFF));
namespace\f94(($l4 + 456) & 0xFFFFFFFF, ($l19) ? $l1 : $t148, ($l19) ? (((($l16 >> 56) & 255)) & 31) : $t150);
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : namespace\__add64($l12, 1));
$l18 = ($l18 + 24) & 0xFFFFFFFF;
continue 1;
}
B471:
if ((((namespace\__loadI328U($l4 + 624)) !== 1))) { goto B54; }
F914::run(($l4 + 624) & 0xFFFFFFFF);
goto B54;
B470:
namespace\f315($l6, $l7, $l5);
$l1 = (namespace\__loadI32($l4 + 456));
$l12 = (namespace\__loadI64($l4 + 464));
F706::run($l4, (($l12 === 0)) ? 1299584 : $l1, $l12);
$l12 = (namespace\__loadI64($l4 + 16));
namespace\__storeI64($l4 + 352, $l12);
namespace\__storeI64($l4 + 344, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l4 + 336, (namespace\__loadI64($l4)));
if ((((namespace\__loadI64($l4 + 472)) === 0))) { goto B519; }
namespace\f80($l1);
B519:
F1064::run(($l4 + 432) & 0xFFFFFFFF, ($l4 + 336) & 0xFFFFFFFF);
if ((($l12 < 1))) { goto B526; }
namespace\f64(($l4 + 336) & 0xFFFFFFFF);
B526:
$l12 = (namespace\__loadI64($l4 + 440));
if ((($l12 !== 0))) { goto B531; }
$t163 = namespace\__loadI32($l4 + 432);
$t164 = namespace\__loadI64($l4 + 448);
namespace\f315($t163, 0, $t164);
$l1 = 0;
if ((((namespace\__loadI328U($l4 + 624)) !== 1))) { goto B26; }
F914::run(($l4 + 624) & 0xFFFFFFFF);
goto B26;
B531:
if ((((namespace\__loadI328U($l4 + 624)) === 0))) { goto B546; }
namespace\__storeI64($l4 + 424, (namespace\__loadI64($l4 + 648)));
namespace\__storeI64($l4 + 416, (namespace\__loadI64($l4 + 640)));
namespace\__storeI64($l4 + 408, (namespace\__loadI64($l4 + 632)));
$t172 = namespace\__loadF64($l2);
$l1 = (F1065::run($l0, ($l4 + 408) & 0xFFFFFFFF, $t172, $l2));
if ((((namespace\__loadI64($l4 + 424)) >= 1))) { goto B227; }
goto B226;
B546:
namespace\__storeI3216($l0 + 3074, 257);
namespace\__storeI64($l0 + 2840, 4608533498688228557);
goto B225;
B228:
namespace\f48(899950532, 138);
namespace\__trap();
B227:
namespace\f64(($l4 + 408) & 0xFFFFFFFF);
B226:
if (($l1 & 1)) { goto B225; }
$t177 = namespace\__loadI32($l4 + 432);
$t178 = namespace\__loadI64($l4 + 448);
namespace\f315($t177, $l12, $t178);
goto B27;
B225:
namespace\__storeI3216($l0 + 3126, 0);
namespace\__storeI328($l0 + 3125, $l13);
namespace\__storeI3216($l0 + 3036, $l11);
namespace\__storeI328($l0 + 3073, $l14);
namespace\__storeI64($l0 + 2832, $l15);
$t179 = namespace\__loadI32($l0 + 1976);
$t180 = namespace\__loadI64($l0 + 1984);
$t181 = namespace\__loadI64($l0 + 1992);
namespace\f315($t179, $t180, $t181);
namespace\__storeI64($l0 + 1992, (namespace\__loadI64($l4 + 448)));
namespace\__storeI64($l0 + 1984, (namespace\__loadI64($l4 + 440)));
namespace\__storeI64($l0 + 1976, (namespace\__loadI64($l4 + 432)));
$l1 = 1;
goto B26;
B54:
namespace\f315($l6, $l7, $l5);
goto B27;
B53:
namespace\f64(($l4 + 600) & 0xFFFFFFFF);
B52:
$l1 = ($l1 + 24) & 0xFFFFFFFF;
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : namespace\__add64($l12, 1));
continue 1;
}
B49:
namespace\f64(($l4 + 600) & 0xFFFFFFFF);
B48:
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : namespace\__add64($l12, 1));
continue 1;
}
B27:
$l1 = 0;
B26:
$__bloodpdfEngineG0 = ($l4 + 656) & 0xFFFFFFFF;
return $l1;
}
}
