<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1656 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l6 = ($__bloodpdfEngineG0 - 960) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
F1028::run(($l6 + 272) & 0xFFFFFFFF, $l3, 44);
$l7 = (namespace\__loadI64($l6 + 288));
$l8 = (namespace\__loadI32($l6 + 272));
$l9 = (namespace\__loadI64($l6 + 280));
if ((($l9 === 0))) { goto B46; }
$t4 = namespace\__loadI32($l2);
$l10 = (namespace\__loadI64($l2 + 16));
$l3 = (int)(($l10 < -6917529027641081856));
$l11 = ($l3) ? $l2 : $t4;
$t6 = namespace\__loadI64($l2 + 8);
$l12 = ($l3) ? (((($l10 >> 56) & 255)) & 31) : $t6;
if ((($l12 === 16))) { goto B58; }
if ((($l12 !== 10))) { goto B57; }
if (((namespace\f21($l11, 1059663, 10)))) { goto B57; }
namespace\__storeI32($l1, 0);
goto B56;
B58:
if ((((namespace\f21($l11, 1059215, 16)) === 0))) { goto B56; }
B57:
$l13 = (namespace\__loadI64($l0 + 16));
$l2 = (namespace\__loadI32($l0));
$l14 = (\is_int($v64 = $l12 + -15) ? $v64 : namespace\__add64($l12, -15));
$l15 = (namespace\__loadI64($l0 + 8));
$l16 = $l15;
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l15 === $l10))) { goto B46; }
$l17 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
if ((((4 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B89; }
$t18 = ($l14 & 0xFFFFFFFF);
if ($t18 === 0) { goto B96; } elseif ($t18 === 1) { goto B89; } elseif ($t18 === 2) { goto B97; } elseif ($t18 === 3) { goto B89; } elseif ($t18 === 4) { goto B98; } else { goto B96; }
B98:
if (((namespace\f21($l11, 1054753, 19)))) { goto B89; }
F1659::run(($l6 + 144) & 0xFFFFFFFF, ($l8 + (namespace\__mul32((((namespace\__remu64($l10, $l9)) & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF, $l4);
if ((!(($l10 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B94; }
if ((($l13 !== 0))) { goto B108; }
namespace\__store24($l6 + 936, 0, $l16, $l2);
F362::run(($l6 + 936) & 0xFFFFFFFF, $l16, $l16, 4153662641);
$l2 = (namespace\__loadI32($l6 + 936));
$l16 = (namespace\__loadI64($l6 + 944));
$l13 = (namespace\__loadI64($l6 + 952));
namespace\__store24($l0, $l13, $l16, $l2);
B108:
namespace\__copy($__bloodpdfEngineM, ((($l2 + (namespace\__mul32((($l10 & 0xFFFFFFFF)), 472))) & 0xFFFFFFFF) + 360) & 0xFFFFFFFF, ($l6 + 144) & 0xFFFFFFFF, 48);
goto B89;
B97:
if ((((namespace\f21($l11, 1052413, 17)) === 0))) { goto B95; }
goto B89;
B96:
if (((namespace\f21($l11, 1057436, 15)))) { goto B89; }
F1071::run(($l6 + 144) & 0xFFFFFFFF, ($l8 + (namespace\__mul32((((namespace\__remu64($l10, $l9)) & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF, $l4);
if ((!(($l10 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B93; }
if ((($l13 !== 0))) { goto B141; }
namespace\__store24($l6 + 936, 0, $l16, $l2);
F362::run(($l6 + 936) & 0xFFFFFFFF, $l16, $l16, 4153662641);
$l2 = (namespace\__loadI32($l6 + 936));
$l16 = (namespace\__loadI64($l6 + 944));
$l13 = (namespace\__loadI64($l6 + 952));
namespace\__store24($l0, $l13, $l16, $l2);
B141:
namespace\__copy($__bloodpdfEngineM, ((($l2 + (namespace\__mul32((($l10 & 0xFFFFFFFF)), 472))) & 0xFFFFFFFF) + 304) & 0xFFFFFFFF, ($l6 + 144) & 0xFFFFFFFF, 56);
goto B89;
B95:
namespace\f65(($l6 + 24) & 0xFFFFFFFF, ($l8 + (namespace\__mul32((((namespace\__remu64($l10, $l9)) & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$l18 = (namespace\__loadI64($l6 + 40));
namespace\__storeI64($l6 + 336, $l18);
namespace\__storeI64($l6 + 328, (namespace\__loadI64($l6 + 32)));
namespace\__storeI64($l6 + 320, (namespace\__loadI64($l6 + 24)));
F887::run($l6, ($l6 + 320) & 0xFFFFFFFF);
$l19 = (namespace\__loadI64($l6 + 16));
$l20 = (namespace\__loadI64($l6 + 8));
$l3 = (namespace\__loadI32($l6 + 4));
$l21 = (namespace\__loadI32($l6));
if ((($l18 < 1))) { goto B180; }
namespace\f64(($l6 + 320) & 0xFFFFFFFF);
B180:
namespace\__storeI64($l6 + 312, $l19);
namespace\__storeI64($l6 + 304, $l20);
namespace\__storeI32($l6 + 300, $l3);
namespace\__storeI32($l6 + 296, $l21);
$l18 = (F1064::run(($l6 + 296) & 0xFFFFFFFF));
if ((((namespace\__loadI64($l6 + 312)) < 1))) { goto B191; }
namespace\f64(($l6 + 296) & 0xFFFFFFFF);
B191:
if ((!(($l10 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B92; }
$l18 = ((($l18 & 255) === 0)) ? 0 : ((($l18 >> 8) & 72057594037927935));
if ((($l13 !== 0))) { goto B200; }
namespace\__store24($l6 + 936, 0, $l16, $l2);
F362::run(($l6 + 936) & 0xFFFFFFFF, $l16, $l16, 4153662641);
$l2 = (namespace\__loadI32($l6 + 936));
$l16 = (namespace\__loadI64($l6 + 944));
$l13 = (namespace\__loadI64($l6 + 952));
namespace\__store24($l0, $l13, $l16, $l2);
B200:
$l3 = ($l2 + (namespace\__mul32((($l10 & 0xFFFFFFFF)), 472))) & 0xFFFFFFFF;
$l21 = ($l18 & 0xFFFFFFFF);
namespace\__storeI328((($l3 + 434) & 0xFFFFFFFF), $l21 >> (16 & 31));
namespace\__storeI3216((($l3 + 432) & 0xFFFFFFFF), $l21);
goto B89;
B94:
namespace\f48(2076831320, 210);
namespace\__trap();
B93:
namespace\f48(2076831320, 223);
namespace\__trap();
B92:
namespace\f48(2076831320, 236);
namespace\__trap();
B89:
$l10 = $l17;
continue 1;
}
B56:
$l22 = (namespace\__loadI32($l0));
namespace\__storeI64($l0, 0);
$l23 = (namespace\__loadI64($l0 + 8));
namespace\__storeI64($l0 + 8, 0);
$l24 = (namespace\__loadI64($l0 + 16));
namespace\__storeI64($l0 + 16, 0);
$l25 = ($l6 + 848) & 0xFFFFFFFF;
$l26 = ($l6 + 792) & 0xFFFFFFFF;
$l27 = ($l6 + 876) & 0xFFFFFFFF;
$l28 = ($l6 + 872) & 0xFFFFFFFF;
$l29 = (($l6 + 416) & 0xFFFFFFFF) | 4;
$l30 = (($l6 + 440) & 0xFFFFFFFF) | 4;
$l31 = ((($l6 + 464) & 0xFFFFFFFF) + 304) & 0xFFFFFFFF;
$l32 = ((($l6 + 464) & 0xFFFFFFFF) + 360) & 0xFFFFFFFF;
$l33 = ($l6 + 908) & 0xFFFFFFFF;
$l21 = ($l6 + 904) & 0xFFFFFFFF;
$l34 = ($l6 + 935) & 0xFFFFFFFF;
$l35 = ($l6 + 933) & 0xFFFFFFFF;
$l36 = 0;
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === $l9))) { goto B264; }
namespace\__storeI328($l31 + 16, 0);
namespace\__storeI64($l31 + 8, 0);
namespace\__storeI64($l31, 0);
namespace\__storeI64($l26, 0);
namespace\__storeI64($l26 + 8, 0);
namespace\__storeI328($l26 + 16, 0);
namespace\__storeI64($l32, 0);
namespace\__storeI64($l32 + 8, 0);
namespace\__storeI64($l25, 0);
namespace\__storeI64($l25 + 8, 0);
namespace\__storeI328($l6 + 840, 2);
namespace\__storeI328($l6 + 816, 0);
namespace\__storeI328($l6 + 864, 2);
namespace\__storeI328($l6 + 624, 0);
namespace\__storeI328($l6 + 704, 0);
namespace\__storeI328($l6 + 464, 0);
namespace\__storeI32($l6 + 872, 1098060);
namespace\__storeI648($l34, 0);
namespace\__storeI6416($l35, 0);
namespace\__storeI64($l27 + 15, 0);
namespace\__storeI64($l27 + 8, 0);
namespace\__storeI64($l27, 0);
namespace\__storeI64($l33, 0);
namespace\__storeI64($l33 + 8, 0);
namespace\__storeI32($l33 + 16, 0);
namespace\__storeI6432($l6 + 929, 0);
namespace\__storeI3216($l6 + 899, 1);
namespace\__storeI328($l6 + 928, 0);
namespace\__storeI32($l6 + 904, 1098060);
$l17 = (\is_int($v64 = $l36 + 1) ? $v64 : namespace\__add64($l36, 1));
$l2 = (int)(($l17 === $l23));
if ((($l12 !== 16))) { goto B298; }
if (((namespace\f21($l11, 1059215, 16)))) { goto B298; }
if ((($l23 === 0))) { goto B298; }
$l3 = ($l22 + (namespace\__mul32((($l36 & 0xFFFFFFFF)), 472))) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, $l32, ($l3 + 360) & 0xFFFFFFFF, 48);
namespace\__copy($__bloodpdfEngineM, $l31, ($l3 + 304) & 0xFFFFFFFF, 56);
$t59 = namespace\__loadI328U((($l3 + 434) & 0xFFFFFFFF));
namespace\__storeI328((((($l6 + 464) & 0xFFFFFFFF) + 434) & 0xFFFFFFFF), $t59);
namespace\__storeI3216($l6 + 896, (namespace\__loadI3216U($l3 + 432)));
B298:
$l36 = ($l2) ? 0 : $l17;
$l37 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
F1028::run(($l6 + 248) & 0xFFFFFFFF, ($l8 + (namespace\__mul32((($l10 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF, 47);
$l17 = 0;
namespace\__storeI64($l30, 0);
namespace\__storeI64($l30 + 8, 0);
namespace\__storeI32($l30 + 16, 0);
namespace\__storeI64($l29, 0);
namespace\__storeI64($l29 + 8, 0);
namespace\__storeI32($l29 + 16, 0);
namespace\__storeI32($l6 + 440, 1098060);
namespace\__storeI32($l6 + 416, 1098060);
$l38 = (namespace\__loadI64($l6 + 264));
$l19 = (namespace\__loadI64($l6 + 256));
$l39 = (namespace\__loadI32($l6 + 248));
$l15 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l15 === $l19))) { goto B263; }
namespace\f934(($l6 + 224) & 0xFFFFFFFF, ($l39 + (namespace\__mul32((($l15 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF);
$l13 = (\is_int($v64 = $l15 + 1) ? $v64 : namespace\__add64($l15, 1));
$l10 = 0;
$l18 = (namespace\__loadI64($l6 + 240));
$l14 = (namespace\__loadI64($l6 + 232));
$l40 = (namespace\__loadI32($l6 + 224));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l16 = $l17;
$l3 = namespace\__mul32((($l10 & 0xFFFFFFFF)), 24);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === $l10))) { goto B354; }
$l2 = ($l40 + $l3) & 0xFFFFFFFF;
F887::run(($l6 + 120) & 0xFFFFFFFF, $l2);
$l17 = (namespace\__loadI64($l6 + 136));
namespace\__storeI64($l6 + 408, $l17);
namespace\__storeI64($l6 + 400, (namespace\__loadI64($l6 + 128)));
namespace\__storeI64($l6 + 392, (namespace\__loadI64($l6 + 120)));
if (((((namespace\f66(($l6 + 392) & 0xFFFFFFFF, 1240560)) & 1) === 0))) { goto B352; }
if (((((namespace\f888($l2, 1245032)) & 1) === 0))) { goto B352; }
if ((($l17 < 1))) { goto B372; }
namespace\f64(($l6 + 392) & 0xFFFFFFFF);
B372:
$l17 = (namespace\__loadI64($l2 + 16));
$t78 = namespace\__loadI64($l2 + 8);
$l17 = (($l17 < -6917529027641081856)) ? (((($l17 >> 56) & 255)) & 31) : $t78;
$l20 = (\is_int($v64 = $l17 + -1) ? $v64 : namespace\__add64($l17, -1));
if (((($l17 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B353; }
namespace\f67(($l6 + 96) & 0xFFFFFFFF, $l2, 4, $l20);
namespace\__storeI64($l6 + 384, (namespace\__loadI64($l6 + 112)));
namespace\__storeI64($l6 + 376, (namespace\__loadI64($l6 + 104)));
namespace\__storeI64($l6 + 368, (namespace\__loadI64($l6 + 96)));
namespace\f65(($l6 + 72) & 0xFFFFFFFF, ($l6 + 368) & 0xFFFFFFFF);
$l17 = (namespace\__loadI64($l6 + 88));
$l20 = (namespace\__loadI64($l6 + 80));
$l2 = (namespace\__loadI32($l6 + 76));
$l3 = (namespace\__loadI32($l6 + 72));
if ((((namespace\__loadI64($l6 + 384)) < 1))) { goto B400; }
namespace\f64(($l6 + 368) & 0xFFFFFFFF);
B400:
namespace\__storeI64($l6 + 360, $l17);
namespace\__storeI64($l6 + 352, $l20);
namespace\__storeI32($l6 + 348, $l2);
namespace\__storeI32($l6 + 344, $l3);
F1660::run(($l6 + 48) & 0xFFFFFFFF, ($l6 + 344) & 0xFFFFFFFF);
$l17 = (namespace\__loadI64($l6 + 64));
$l20 = (namespace\__loadI64($l6 + 56));
$l2 = (namespace\__loadI32($l6 + 52));
$l3 = (namespace\__loadI32($l6 + 48));
if ((((namespace\__loadI64($l6 + 360)) < 1))) { goto B419; }
namespace\f64(($l6 + 344) & 0xFFFFFFFF);
B419:
if ((($l16 < 1))) { goto B425; }
namespace\f64($l28);
B425:
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
namespace\__storeI64($l6 + 888, $l17);
namespace\__storeI64($l6 + 880, $l20);
namespace\__storeI32($l6 + 876, $l2);
namespace\__storeI32($l6 + 872, $l3);
continue 2;
B354:
namespace\f325($l40, $l14, $l18);
$l17 = $l16;
$l15 = $l13;
continue 3;
B353:
namespace\f45(2076831320, 115);
namespace\__trap();
B352:
if (((((namespace\f322(($l6 + 392) & 0xFFFFFFFF, 1221976)) & 1) === 0))) { goto B446; }
if ((((namespace\__loadI64($l6 + 408)) < 1))) { goto B450; }
namespace\f64(($l6 + 392) & 0xFFFFFFFF);
B450:
$l17 = (namespace\__loadI64($l2 + 16));
namespace\__storeI64($l6 + 216, $l17);
namespace\__storeI64($l6 + 208, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l6 + 200, (namespace\__loadI64($l2)));
if ((($l17 > 0))) { goto B464; }
if ((($l17 !== -5764607523034234880))) { goto B463; }
B464:
namespace\f73(($l6 + 200) & 0xFFFFFFFF);
B463:
if ((((namespace\__loadI64($l6 + 920)) < 1))) { goto B472; }
namespace\f64($l21);
B472:
namespace\__storeI64($l21 + 16, (namespace\__loadI64($l6 + 216)));
namespace\__storeI64($l21 + 8, (namespace\__loadI64($l6 + 208)));
namespace\__storeI64($l21, (namespace\__loadI64($l6 + 200)));
goto B445;
B446:
$l17 = (F1064::run(($l6 + 392) & 0xFFFFFFFF));
if (((($l17 & 255) !== 1))) { goto B486; }
$l2 = (($l17 & 0xFFFFFFFF)) >> (8 & 31);
if ((((namespace\__loadI64($l6 + 408)) < 1))) { goto B492; }
namespace\f64(($l6 + 392) & 0xFFFFFFFF);
B492:
namespace\__storeI3216($l6 + 896, $l2);
namespace\__storeI328((((($l6 + 464) & 0xFFFFFFFF) + 434) & 0xFFFFFFFF), $l2 >> (16 & 31));
goto B445;
B486:
$l17 = (F1101::run($l2, $l5));
if (((($l17 & 255) === 1))) { goto B504; }
$l41 = 1;
$l17 = (namespace\__loadI64($l6 + 408));
$t117 = namespace\__loadI64($l6 + 400);
$l42 = (int)(($l17 < -6917529027641081856));
if ((((($l42) ? (((($l17 >> 56) & 255)) & 31) : $t117) === 4))) { goto B503; }
goto B502;
B504:
$l2 = (((($l17 >> 8) & 72057594037927935)) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l6 + 408)) < 1))) { goto B519; }
namespace\f64(($l6 + 392) & 0xFFFFFFFF);
B519:
namespace\__storeI32($l1, $l2);
goto B445;
B503:
$t121 = namespace\__loadI32($l6 + 392);
$l41 = (int)(((namespace\__loadI32((($l42) ? (($l6 + 392) & 0xFFFFFFFF) : $t121))) !== 1701736302));
B502:
if ((($l17 < 1))) { goto B532; }
namespace\f64(($l6 + 392) & 0xFFFFFFFF);
B532:
if ((($l41 === 0))) { goto B445; }
$l17 = (namespace\__loadI64((($l2 + 16) & 0xFFFFFFFF)));
$t126 = namespace\__loadI64((($l2 + 8) & 0xFFFFFFFF));
$l41 = (int)(($l17 < -6917529027641081856));
$l17 = ($l41) ? (((($l17 >> 56) & 255)) & 31) : $t126;
$t127 = namespace\__loadI32($l2);
$l2 = ($l41) ? $l2 : $t127;
if ((($l15 !== 0))) { goto B546; }
F92::run(($l6 + 440) & 0xFFFFFFFF, $l2, $l17, 4153662641);
namespace\f187(($l6 + 440) & 0xFFFFFFFF, 1094620, 1, 4153662641);
goto B445;
B546:
F92::run(($l6 + 416) & 0xFFFFFFFF, $l2, $l17, 4153662641);
namespace\f187(($l6 + 416) & 0xFFFFFFFF, 1094620, 1, 4153662641);
B445:
$l10 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l3 = ($l3 + 24) & 0xFFFFFFFF;
continue 1;
}
break;
}
break;
}
B264:
F364::run($l22, $l23, $l24);
goto B46;
B263:
namespace\f325($l39, $l19, $l38);
$l10 = (namespace\__loadI64($l6 + 456));
$t130 = namespace\__loadI64($l6 + 448);
if (((((($l10 < -6917529027641081856)) ? (((($l10 >> 56) & 255)) & 31) : $t130) === 0))) { goto B570; }
F1659::run(($l6 + 144) & 0xFFFFFFFF, ($l6 + 440) & 0xFFFFFFFF, $l4);
if ((((namespace\__loadI64($l6 + 456)) < 1))) { goto B577; }
namespace\f64(($l6 + 440) & 0xFFFFFFFF);
B577:
namespace\__copy($__bloodpdfEngineM, $l32, ($l6 + 144) & 0xFFFFFFFF, 48);
goto B569;
B570:
if ((($l10 < 1))) { goto B569; }
namespace\f64(($l6 + 440) & 0xFFFFFFFF);
B569:
$l10 = (namespace\__loadI64($l6 + 432));
$t136 = namespace\__loadI64($l6 + 424);
if (((((($l10 < -6917529027641081856)) ? (((($l10 >> 56) & 255)) & 31) : $t136) === 0))) { goto B591; }
F1071::run(($l6 + 144) & 0xFFFFFFFF, ($l6 + 416) & 0xFFFFFFFF, $l4);
if ((((namespace\__loadI64($l6 + 432)) < 1))) { goto B598; }
namespace\f64(($l6 + 416) & 0xFFFFFFFF);
B598:
namespace\__copy($__bloodpdfEngineM, $l31, ($l6 + 144) & 0xFFFFFFFF, 56);
goto B590;
B591:
if ((($l10 < 1))) { goto B590; }
namespace\f64(($l6 + 416) & 0xFFFFFFFF);
B590:
$t141 = namespace\f74($l0, 472, 4153662641);
namespace\__copy($__bloodpdfEngineM, $t141, ($l6 + 464) & 0xFFFFFFFF, 472);
$l10 = $l37;
continue 1;
}
B46:
namespace\f325($l8, $l9, $l7);
$__bloodpdfEngineG0 = ($l6 + 960) & 0xFFFFFFFF;
}
}
