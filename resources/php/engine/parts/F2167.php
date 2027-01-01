<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2167 {
public static function run($l0, $l1, $l2, $l3) {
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
$l28 = 0.0;
$l29 = 0.0;
$l30 = 0.0;
$l31 = 0.0;
$l32 = 0.0;
$l33 = 0;
$l34 = 0;
$l35 = 0.0;
$l36 = 0;
$l4 = ($__bloodpdfEngineG0 - 1008) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = 0;
namespace\__fill($__bloodpdfEngineM, ($l4 + 544) & 0xFFFFFFFF, 0, 48);
namespace\__zero24($l4 + 808);
namespace\f75(($l4 + 352) & 0xFFFFFFFF, 0, 0, 0, 24, 1994294689);
$l6 = (namespace\__loadI64($l4 + 360));
$l7 = (namespace\__loadI32($l4 + 352));
namespace\__zero24($l7);
namespace\__storeI64($l4 + 792, 1);
namespace\__storeI32($l4 + 788, 0);
namespace\__storeI64($l4 + 800, $l6);
namespace\__storeI32($l4 + 784, $l7);
namespace\f65(($l4 + 328) & 0xFFFFFFFF, $l1);
$l8 = (namespace\__loadI64($l4 + 344));
namespace\__storeI64($l4 + 776, $l8);
namespace\__storeI64($l4 + 768, (namespace\__loadI64($l4 + 336)));
namespace\__storeI64($l4 + 760, (namespace\__loadI64($l4 + 328)));
F887::run(($l4 + 304) & 0xFFFFFFFF, ($l4 + 760) & 0xFFFFFFFF);
$l9 = (namespace\__loadI64($l4 + 320));
namespace\__storeI64($l4 + 752, $l9);
$l10 = (namespace\__loadI64($l4 + 312));
namespace\__storeI64($l4 + 744, $l10);
namespace\__storeI32($l4 + 740, (namespace\__loadI32($l4 + 308)));
$l1 = (namespace\__loadI32($l4 + 304));
namespace\__storeI32($l4 + 736, $l1);
$l11 = (int)(($l9 < -6917529027641081856));
if ((((($l11) ? (((($l9 >> 56) & 255)) & 31) : $l10) !== 4))) { goto B73; }
$l5 = (int)(((namespace\__loadI32((($l11) ? (($l4 + 736) & 0xFFFFFFFF) : $l1))) === 1701736302));
B73:
if ((($l9 < 1))) { goto B80; }
namespace\f64(($l4 + 736) & 0xFFFFFFFF);
$l8 = (namespace\__loadI64($l4 + 776));
B80:
if (($l5)) { goto B89; }
$l10 = 0;
$t14 = namespace\__loadI64($l4 + 768);
$l5 = (int)(($l8 < -6917529027641081856));
$l12 = ($l5) ? (((($l8 >> 56) & 255)) & 31) : $t14;
if ((($l12 !== 0))) { goto B88; }
B89:
if ((($l8 < 1))) { goto B99; }
namespace\f64(($l4 + 760) & 0xFFFFFFFF);
B99:
F1081::run($l7, 1, $l6);
namespace\__fill($__bloodpdfEngineM, $l0, 0, 48);
goto B87;
B88:
$l13 = ($l0 + 24) & 0xFFFFFFFF;
namespace\__zero24($l4 + 904);
$t17 = namespace\__loadI32($l4 + 760);
$l14 = ($l5) ? (($l4 + 760) & 0xFFFFFFFF) : $t17;
$l15 = ($l14 + 1) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l10 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B122; }
$l6 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l7 = ($l10 & 0xFFFFFFFF);
$l1 = ($l15 + $l7) & 0xFFFFFFFF;
$l11 = ($l14 + $l7) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l7 = $l11;
$l9 = $l6;
$l5 = $l1;
$l8 = $l10;
if ((($l12 === $l8))) { goto B122; }
$l10 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
$l16 = (namespace\__loadI328U($l7));
if ((($l16 > 32))) { goto B138; }
$l1 = ($l5 + 1) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
$l11 = ($l7 + 1) & 0xFFFFFFFF;
if (((((namespace\__shru64(4294981120, $l16)) & 0xFFFFFFFF)) & 1)) { continue 1; }
B138:
break;
}
if ((($l16 === 91))) { goto B118; }
$l10 = ((($l8 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN))) ? $l12 : $l8;
$l5 = 0;
$l9 = $l8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l9 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B119; }
$l1 = (namespace\__loadI328U($l7));
if ((($l1 !== 40))) { goto B161; }
$l1 = ($l5 + 1) & 0xFFFFFFFF;
if (((($l1 >= 0x80000000 ? $l1 - 0x100000000 : $l1) < ($l5 >= 0x80000000 ? $l5 - 0x100000000 : $l5)))) { goto B121; }
$l5 = $l1;
goto B160;
B161:
if ((($l1 !== 41))) { goto B173; }
if (((($l5 >= 0x80000000 ? $l5 - 0x100000000 : $l5) > namespace\__s32(0)))) { goto B172; }
B173:
if (($l5)) { goto B160; }
if ((($l1 === 91))) { goto B120; }
$l5 = 0;
if ((((int)(($l1 < 33))) & (((namespace\__shru64(4294981120, $l1)) & 0xFFFFFFFF)))) { goto B120; }
goto B160;
B172:
$l5 = ($l5 + 4294967295) & 0xFFFFFFFF;
B160:
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
continue 1;
}
B122:
$l17 = (namespace\__loadI64($l4 + 920));
$l18 = (namespace\__loadI64($l4 + 912));
$l16 = (namespace\__loadI32($l4 + 904));
if ((((namespace\__loadI64($l4 + 776)) < 1))) { goto B201; }
namespace\f64(($l4 + 760) & 0xFFFFFFFF);
B201:
$l19 = ((($l4 + 544) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l20 = $l3 & 1;
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === $l18))) { goto B219; }
$l6 = (namespace\__loadI64($l4 + 816));
if ((((255 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B219; }
$l21 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
$l7 = ($l16 + (namespace\__mul32((($l9 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if (((((namespace\f66($l7, 1232496)) & 1) === 0))) { goto B227; }
if (((((namespace\f888($l7, 1246304)) & 1) === 0))) { goto B227; }
$l9 = (namespace\__loadI64($l7 + 16));
$t46 = namespace\__loadI64($l7 + 8);
$l9 = (($l9 < -6917529027641081856)) ? (((($l9 >> 56) & 255)) & 31) : $t46;
$l10 = (\is_int($v64 = $l9 + -1) ? $v64 : namespace\__add64($l9, -1));
if (((($l9 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B218; }
namespace\f67(($l4 + 24) & 0xFFFFFFFF, $l7, 1, $l10);
namespace\__storeI64($l4 + 728, (namespace\__loadI64($l4 + 40)));
namespace\__storeI64($l4 + 720, (namespace\__loadI64($l4 + 32)));
namespace\__storeI64($l4 + 712, (namespace\__loadI64($l4 + 24)));
namespace\f934(($l4 + 688) & 0xFFFFFFFF, ($l4 + 712) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 728)) < 1))) { goto B250; }
namespace\f64(($l4 + 712) & 0xFFFFFFFF);
B250:
$l11 = ((namespace\__loadI32($l4 + 784)) + (namespace\__mul32((($l6 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l12 = (namespace\__loadI64($l4 + 792));
$l22 = (namespace\__loadI64($l4 + 704));
$l23 = (namespace\__loadI64($l4 + 696));
$l10 = $l23;
$l3 = (namespace\__loadI32($l4 + 688));
$l7 = $l3;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === 0))) { goto B217; }
namespace\f65($l4, $l7);
$l9 = (namespace\__loadI64($l4 + 16));
namespace\__storeI64($l4 + 680, $l9);
$l8 = (namespace\__loadI64($l4 + 8));
namespace\__storeI64($l4 + 672, $l8);
$l5 = (namespace\__loadI32($l4 + 4));
namespace\__storeI32($l4 + 668, $l5);
$l1 = (namespace\__loadI32($l4));
namespace\__storeI32($l4 + 664, $l1);
if (((((($l9 < -6917529027641081856)) ? (((($l9 >> 56) & 255)) & 31) : $l8) === 0))) { goto B286; }
if ((!(($l6 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B216; }
F2168::run($l11, $l1, $l5, $l8, $l9);
goto B285;
B286:
if ((($l9 < 1))) { goto B285; }
namespace\f64(($l4 + 664) & 0xFFFFFFFF);
B285:
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
$l7 = ($l7 + 24) & 0xFFFFFFFF;
continue 1;
}
B227:
F887::run(($l4 + 256) & 0xFFFFFFFF, $l7);
$l9 = (namespace\__loadI64($l4 + 272));
namespace\__storeI64($l4 + 656, $l9);
namespace\__storeI64($l4 + 648, (namespace\__loadI64($l4 + 264)));
namespace\__storeI64($l4 + 640, (namespace\__loadI64($l4 + 256)));
if (((namespace\f66(($l4 + 640) & 0xFFFFFFFF, 1231184)) & 1)) { goto B214; }
if ((($l9 < 1))) { goto B213; }
namespace\f64(($l4 + 640) & 0xFFFFFFFF);
goto B213;
B219:
namespace\f325($l16, $l18, $l17);
$l5 = (namespace\__loadI32($l4 + 784));
$l7 = ($l5 + 8) & 0xFFFFFFFF;
$l9 = -1;
$l8 = (namespace\__loadI64($l4 + 792));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
if ((($l8 === $l9))) { goto B215; }
$l10 = (namespace\__loadI64($l7));
$l7 = ($l7 + 24) & 0xFFFFFFFF;
if ((($l10 === 0))) { continue 1; }
break;
}
namespace\__storeI64($l13 + 16, (namespace\__loadI64($l4 + 800)));
namespace\__storeI64($l13 + 8, (namespace\__loadI64($l4 + 792)));
namespace\__storeI64($l13, (namespace\__loadI64($l4 + 784)));
namespace\__storeI64($l0, (namespace\__loadI64($l4 + 808)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l4 + 816)));
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l4 + 824)));
goto B87;
B218:
namespace\f45(997147344, 51);
namespace\__trap();
B217:
namespace\f325($l3, $l23, $l22);
goto B212;
B216:
namespace\f48(997147344, 74);
namespace\__trap();
B215:
$t83 = namespace\__loadI64($l4 + 800);
F1081::run($l5, $l8, $t83);
namespace\__zero24($l13);
namespace\__storeI64($l0, (namespace\__loadI64($l4 + 808)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l4 + 816)));
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l4 + 824)));
goto B87;
B214:
$l5 = (namespace\f888(($l4 + 640) & 0xFFFFFFFF, 1245032));
if ((($l9 < 1))) { goto B376; }
namespace\f64(($l4 + 640) & 0xFFFFFFFF);
B376:
if (((($l5 & 1) === 0))) { goto B213; }
if ((($l20 === 0))) { goto B383; }
namespace\f325($l16, $l18, $l17);
$t91 = namespace\__loadI32($l4 + 784);
$t92 = namespace\__loadI64($l4 + 792);
$t93 = namespace\__loadI64($l4 + 800);
F1081::run($t91, $t92, $t93);
if ((((namespace\__loadI64($l4 + 824)) === 0))) { goto B391; }
namespace\f85((namespace\__loadI6432U($l4 + 808)));
B391:
namespace\__fill($__bloodpdfEngineM, $l0, 0, 48);
goto B87;
B383:
$l9 = (namespace\__loadI64($l7 + 16));
$t98 = namespace\__loadI64($l7 + 8);
$l9 = (($l9 < -6917529027641081856)) ? (((($l9 >> 56) & 255)) & 31) : $t98;
$l10 = (\is_int($v64 = $l9 + -1) ? $v64 : namespace\__add64($l9, -1));
if (((($l9 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B403; }
namespace\f67(($l4 + 96) & 0xFFFFFFFF, $l7, 7, $l10);
namespace\__storeI64($l4 + 632, (namespace\__loadI64($l4 + 112)));
namespace\__storeI64($l4 + 624, (namespace\__loadI64($l4 + 104)));
namespace\__storeI64($l4 + 616, (namespace\__loadI64($l4 + 96)));
F1028::run(($l4 + 480) & 0xFFFFFFFF, ($l4 + 616) & 0xFFFFFFFF, 44);
if ((((namespace\__loadI64($l4 + 632)) < 1))) { goto B419; }
namespace\f64(($l4 + 616) & 0xFFFFFFFF);
B419:
$l9 = (namespace\__loadI64($l4 + 496));
$l7 = (namespace\__loadI32($l4 + 480));
$l10 = (namespace\__loadI64($l4 + 488));
if (((($l10 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B402; }
namespace\f65(($l4 + 72) & 0xFFFFFFFF, $l7);
$l8 = (namespace\__loadI64($l4 + 88));
namespace\__storeI64($l4 + 520, $l8);
namespace\__storeI64($l4 + 512, (namespace\__loadI64($l4 + 80)));
namespace\__storeI64($l4 + 504, (namespace\__loadI64($l4 + 72)));
F887::run(($l4 + 48) & 0xFFFFFFFF, ($l4 + 504) & 0xFFFFFFFF);
$l12 = (namespace\__loadI64($l4 + 64));
$l22 = (namespace\__loadI64($l4 + 56));
$l5 = (namespace\__loadI32($l4 + 52));
$l1 = (namespace\__loadI32($l4 + 48));
if ((($l8 < 1))) { goto B450; }
namespace\f64(($l4 + 504) & 0xFFFFFFFF);
B450:
namespace\__storeI64($l4 + 608, $l12);
namespace\__storeI64($l4 + 600, $l22);
namespace\__storeI32($l4 + 596, $l5);
namespace\__storeI32($l4 + 592, $l1);
F2167::run(($l4 + 544) & 0xFFFFFFFF, ($l7 + 24) & 0xFFFFFFFF, $l2, 1);
namespace\f325($l7, $l10, $l9);
$l11 = (namespace\__loadI32($l4 + 568));
namespace\__storeI64($l19, 0);
$l22 = (namespace\__loadI64($l4 + 576));
namespace\__storeI64($l19 + 8, 0);
$l24 = (namespace\__loadI64($l4 + 584));
namespace\__storeI64($l19 + 16, 0);
$l3 = (namespace\__loadI32($l4 + 544));
namespace\__storeI64($l4 + 544, 0);
$l12 = (namespace\__loadI64($l4 + 552));
namespace\__storeI64($l4 + 552, 0);
$l25 = (namespace\__loadI64($l4 + 560));
namespace\__storeI64($l4 + 560, 0);
if (((((int)(($l12 === 0))) === 0))) { goto B479; }
F1081::run($l11, $l22, $l24);
if ((($l25 === 0))) { goto B483; }
namespace\f85($l3);
B483:
$l9 = $l21;
if ((((namespace\__loadI64($l4 + 608)) < 1))) { continue 1; }
namespace\f64(($l4 + 592) & 0xFFFFFFFF);
goto B212;
B479:
$l9 = (namespace\__loadI64($l4 + 608));
$t128 = namespace\__loadI64($l4 + 600);
$l7 = (int)(($l9 < -6917529027641081856));
$l9 = namespace\__add64((($l7) ? (((($l9 >> 56) & 255)) & 31) : $t128), -8);
if ((((1 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B401; }
$t130 = namespace\__loadI32($l4 + 592);
$l7 = ($l7) ? (($l4 + 592) & 0xFFFFFFFF) : $t130;
$t131 = ($l9 & 0xFFFFFFFF);
if ($t131 === 0) { goto B506; } elseif ($t131 === 1) { goto B505; } else { goto B506; }
B506:
if ((((namespace\__loadI64($l7)) === 8388348126283724129))) { goto B504; }
goto B401;
B505:
if (((namespace\f21($l7, 1055893, 9)))) { goto B401; }
B504:
F1081::run($l11, $l22, $l24);
$l26 = 0;
$l9 = (namespace\__loadI64($l4 + 608));
$t137 = namespace\__loadI64($l4 + 600);
$l7 = (int)(($l9 < -6917529027641081856));
if ((((($l7) ? (((($l9 >> 56) & 255)) & 31) : $t137) !== 9))) { goto B521; }
$t139 = namespace\__loadI32($l4 + 592);
$l26 = (int)(((namespace\f21(($l7) ? (($l4 + 592) & 0xFFFFFFFF) : $t139, 1055893, 9)) === 0));
B521:
if ((($l9 < 1))) { goto B532; }
namespace\f64(($l4 + 592) & 0xFFFFFFFF);
B532:
$l27 = $l26 ^ 1;
$l7 = $l3;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l12 === 0))) { goto B542; }
if ((!((255 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B541; }
$l9 = $l21;
if ((($l25 === 0))) { continue 2; }
namespace\f85($l3);
goto B212;
B542:
$l9 = $l21;
if ((($l25 === 0))) { continue 2; }
namespace\f85($l3);
goto B212;
B541:
$l28 = (namespace\__loadF64((($l7 + 24) & 0xFFFFFFFF)));
$l29 = (namespace\__loadF64((($l7 + 32) & 0xFFFFFFFF)));
$l30 = (namespace\__loadF64((($l7 + 40) & 0xFFFFFFFF)));
$l1 = (namespace\__loadI328U((($l7 + 48) & 0xFFFFFFFF)));
$l31 = (namespace\__loadF64((($l7 + 8) & 0xFFFFFFFF)));
$l32 = (namespace\__loadF64((($l7 + 16) & 0xFFFFFFFF)));
$l11 = (namespace\__loadI328U((($l7 + 49) & 0xFFFFFFFF)));
$l14 = (namespace\__loadI328U((($l7 + 52) & 0xFFFFFFFF)));
$l15 = (namespace\__loadI328U((($l7 + 53) & 0xFFFFFFFF)));
$l33 = (namespace\__loadI3216U((($l7 + 54) & 0xFFFFFFFF)));
$l34 = (namespace\__loadI328U((($l7 + 56) & 0xFFFFFFFF)));
$l35 = (namespace\__loadF64($l7));
$l5 = (F791::run(($l4 + 808) & 0xFFFFFFFF, 64, 1994294689));
namespace\__storeI328($l5 + 56, $l34 & 1);
namespace\__storeI3216($l5 + 54, $l33);
namespace\__storeI328($l5 + 53, $l15 & 1);
namespace\__storeI328($l5 + 52, $l14 & 1);
namespace\__storeI328($l5 + 51, $l27);
namespace\__storeI328($l5 + 50, $l26);
namespace\__storeI328($l5 + 49, $l11 & 1);
namespace\__storeF64($l5 + 16, $l32);
namespace\__storeF64($l5 + 8, $l31);
namespace\__storeF64($l5, $l35);
namespace\__storeI328($l5 + 48, $l1);
namespace\__storeF64($l5 + 40, $l30);
namespace\__storeF64($l5 + 32, $l29);
namespace\__storeF64($l5 + 24, $l28);
$t159 = namespace\__loadI64($l4 + 816);
$l6 = (\is_int($v64 = $t159 + 1) ? $v64 : namespace\__add64($t159, 1));
namespace\__storeI64($l4 + 816, $l6);
$l5 = (namespace\f74(($l4 + 784) & 0xFFFFFFFF, 24, 1994294689));
namespace\__zero24($l5);
$l12 = (\is_int($v64 = $l12 + -1) ? $v64 : namespace\__add64($l12, -1));
$l7 = ($l7 + 64) & 0xFFFFFFFF;
continue 1;
}
B403:
namespace\f45(997147344, 102);
namespace\__trap();
B402:
namespace\f325($l7, $l10, $l9);
goto B212;
B401:
$l9 = (F1033::run(($l4 + 592) & 0xFFFFFFFF));
$l7 = (((($l9 >> 32) & 4294967295)) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l4 + 608)) < 1))) { goto B621; }
namespace\f64(($l4 + 592) & 0xFFFFFFFF);
B621:
$l7 = ((($l7 >= 0x80000000 ? $l7 - 0x100000000 : $l7) > namespace\__s32(1))) ? $l7 : 1;
$l36 = ((($l9 & 255) === 0)) ? 1 : ((((($l7 >= 0x80000000 ? $l7 - 0x100000000 : $l7) < namespace\__s32(64))) ? $l7 : 64));
$l14 = ($l11 + 24) & 0xFFFFFFFF;
$l23 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l23 === $l36))) { goto B634; }
$l8 = (namespace\__loadI64($l4 + 816));
if ((!((255 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B633; }
F1081::run($l11, $l22, $l24);
$l9 = $l21;
if ((($l25 === 0))) { continue 2; }
namespace\f85($l3);
goto B212;
B634:
F1081::run($l11, $l22, $l24);
$l9 = $l21;
if ((($l25 === 0))) { continue 2; }
namespace\f85($l3);
goto B212;
B633:
if ((($l22 === 0))) { goto B655; }
$l1 = ((namespace\__loadI32($l4 + 784)) + (namespace\__mul32((($l8 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l10 = (namespace\__loadI64($l11 + 8));
$l7 = 0;
$l6 = (namespace\__loadI64($l4 + 792));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === 0))) { goto B655; }
if ((!(($l8 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B669; }
$l5 = ((namespace\__loadI32($l11)) + $l7) & 0xFFFFFFFF;
namespace\__storeI64($l4 + 456, (namespace\__loadI64($l5)));
namespace\__storeI64($l4 + 464, (namespace\__loadI64($l5 + 8)));
$l9 = (namespace\__loadI64($l5 + 16));
namespace\__storeI64($l4 + 472, $l9);
if ((($l9 > 0))) { goto B682; }
if ((($l9 !== -5764607523034234880))) { goto B681; }
B682:
namespace\f73(($l4 + 456) & 0xFFFFFFFF);
$l9 = (namespace\__loadI64($l4 + 472));
B681:
$t182 = namespace\__loadI32($l4 + 456);
$t183 = namespace\__loadI32($l4 + 460);
$t184 = namespace\__loadI64($l4 + 464);
F2168::run($l1, $t182, $t183, $t184, $l9);
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
$l7 = ($l7 + 24) & 0xFFFFFFFF;
continue 1;
B669:
break;
}
namespace\f48(997147344, 236);
namespace\__trap();
B655:
$l23 = (\is_int($v64 = $l23 + 1) ? $v64 : namespace\__add64($l23, 1));
$l9 = 0;
$l7 = $l14;
$l5 = $l3;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l12 === $l9))) { continue 2; }
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
$t186 = namespace\__loadI64($l4 + 816);
if ((((255 ^ \PHP_INT_MIN) < ($t186 ^ \PHP_INT_MIN)))) { continue 2; }
namespace\__copy($__bloodpdfEngineM, ($l4 + 392) & 0xFFFFFFFF, $l5, 64);
$t188 = F68::run(($l4 + 808) & 0xFFFFFFFF, 64, 1994294689);
namespace\__copy($__bloodpdfEngineM, $t188, ($l4 + 392) & 0xFFFFFFFF, 64);
if ((!(($l9 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B721; }
namespace\__storeI64($l4 + 384, (namespace\__loadI64($l7 + 16)));
namespace\__storeI64($l4 + 376, (namespace\__loadI64($l7 + 8)));
namespace\__storeI64($l4 + 368, (namespace\__loadI64($l7)));
F997::run(($l4 + 368) & 0xFFFFFFFF);
$l1 = (namespace\f74(($l4 + 784) & 0xFFFFFFFF, 24, 1994294689));
namespace\__storeI64($l1 + 16, (namespace\__loadI64($l4 + 384)));
namespace\__storeI64($l1 + 8, (namespace\__loadI64($l4 + 376)));
namespace\__storeI64($l1, (namespace\__loadI64($l4 + 368)));
goto B720;
B721:
$l1 = (namespace\f74(($l4 + 784) & 0xFFFFFFFF, 24, 1994294689));
namespace\__zero24($l1);
B720:
$l7 = ($l7 + 24) & 0xFFFFFFFF;
$l5 = ($l5 + 64) & 0xFFFFFFFF;
continue 1;
}
break;
}
B213:
namespace\f65(($l4 + 232) & 0xFFFFFFFF, $l7);
namespace\__storeI64($l4 + 1000, (namespace\__loadI64($l4 + 248)));
namespace\__storeI64($l4 + 992, (namespace\__loadI64($l4 + 240)));
namespace\__storeI64($l4 + 984, (namespace\__loadI64($l4 + 232)));
F887::run(($l4 + 208) & 0xFFFFFFFF, ($l4 + 984) & 0xFFFFFFFF);
$l9 = (namespace\__loadI64($l4 + 224));
namespace\__storeI64($l4 + 976, $l9);
$l10 = (namespace\__loadI64($l4 + 216));
namespace\__storeI64($l4 + 968, $l10);
namespace\__storeI32($l4 + 964, (namespace\__loadI32($l4 + 212)));
$l7 = (namespace\__loadI32($l4 + 208));
namespace\__storeI32($l4 + 960, $l7);
$l5 = (int)(($l9 < -6917529027641081856));
$l7 = ($l5) ? (($l4 + 960) & 0xFFFFFFFF) : $l7;
$l6 = ((($l9 >> 56) & 255)) & 31;
$l8 = ($l5) ? $l6 : $l10;
if ((($l8 === 11))) { goto B779; }
if ((($l8 !== 4))) { goto B778; }
if ((((namespace\__loadI32($l7)) !== 1869903201))) { goto B778; }
if ((($l9 < 1))) { goto B789; }
namespace\f64(($l4 + 960) & 0xFFFFFFFF);
B789:
if ((((namespace\__loadI64($l4 + 1000)) < 1))) { goto B794; }
namespace\f64(($l4 + 984) & 0xFFFFFFFF);
B794:
$l1 = 0;
namespace\__storeI32($l4 + 531, 0);
namespace\__storeI32($l4 + 528, 0);
$l9 = 0;
$l29 = 0.0;
$l11 = 0;
$l5 = 0;
$l3 = 0;
$l14 = 0;
$l15 = 0;
$l33 = 0;
goto B776;
B779:
if (((namespace\f21($l7, 1051169, 11)))) { goto B813; }
if ((($l9 < 1))) { goto B817; }
namespace\f64(($l4 + 960) & 0xFFFFFFFF);
B817:
if ((((namespace\__loadI64($l4 + 1000)) < 1))) { goto B822; }
namespace\f64(($l4 + 984) & 0xFFFFFFFF);
B822:
$l11 = 0;
namespace\__storeI32($l4 + 531, 0);
namespace\__storeI32($l4 + 528, 0);
$l9 = 0;
$l29 = 0.0;
$l33 = 6;
$l1 = 5;
$l5 = 5;
goto B777;
B813:
if (((namespace\f21($l7, 1051145, 11)))) { goto B778; }
if ((($l9 < 1))) { goto B841; }
namespace\f64(($l4 + 960) & 0xFFFFFFFF);
B841:
if ((((namespace\__loadI64($l4 + 1000)) < 1))) { goto B846; }
namespace\f64(($l4 + 984) & 0xFFFFFFFF);
B846:
$l11 = 0;
namespace\__storeI32($l4 + 531, 0);
namespace\__storeI32($l4 + 528, 0);
$l9 = 0;
$l29 = 0.0;
$l33 = 7;
$l1 = 6;
$l5 = 6;
goto B777;
B778:
if (((((namespace\f66(($l4 + 960) & 0xFFFFFFFF, 1231160)) & 1) === 0))) { goto B869; }
if (((((namespace\f888(($l4 + 960) & 0xFFFFFFFF, 1245032)) & 1) === 0))) { goto B869; }
if ((($l9 < 1))) { goto B876; }
namespace\f64(($l4 + 960) & 0xFFFFFFFF);
B876:
$l9 = (namespace\__loadI64($l4 + 1000));
$t228 = namespace\__loadI64($l4 + 992);
$l9 = (($l9 < -6917529027641081856)) ? (((($l9 >> 56) & 255)) & 31) : $t228;
$l10 = (\is_int($v64 = $l9 + -1) ? $v64 : namespace\__add64($l9, -1));
if (((($l9 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B868; }
namespace\f67(($l4 + 120) & 0xFFFFFFFF, ($l4 + 984) & 0xFFFFFFFF, 12, $l10);
$l9 = (namespace\__loadI64($l4 + 136));
namespace\__storeI64($l4 + 952, $l9);
namespace\__storeI64($l4 + 944, (namespace\__loadI64($l4 + 128)));
namespace\__storeI64($l4 + 936, (namespace\__loadI64($l4 + 120)));
if ((((namespace\__loadI64($l4 + 1000)) < 1))) { goto B896; }
namespace\f64(($l4 + 984) & 0xFFFFFFFF);
B896:
$t235 = namespace\__loadF64($l2);
$t236 = namespace\__loadF64($l2 + 8);
$t237 = namespace\__loadF64($l2 + 16);
$t238 = namespace\__loadF64($l2 + 24);
$t239 = namespace\__loadF64($l2 + 40);
$t240 = namespace\__loadF64($l2 + 64);
$t241 = namespace\__loadF64($l2 + 72);
$t242 = namespace\__loadF64($l2 + 80);
$t243 = namespace\__loadF64($l2 + 88);
F1239::run(($l4 + 904) & 0xFFFFFFFF, ($l4 + 936) & 0xFFFFFFFF, $t235, $t236, $t237, $t238, $t239, $t240, $t241, $t242, $t243, 0.0, 0.0);
if ((($l9 < 1))) { goto B912; }
namespace\f64(($l4 + 936) & 0xFFFFFFFF);
B912:
if ((((namespace\__loadI328U($l4 + 904)) !== 1))) { goto B212; }
$l29 = (namespace\__loadF64($l4 + 920));
$l28 = (namespace\__loadF64($l4 + 912));
$l7 = (namespace\__loadI328U($l4 + 928)) & 255;
if ((($l7 !== 1))) { goto B924; }
if (((((int)(($l28 >= (0.0)))) === 0))) { goto B924; }
$l11 = 0;
namespace\__storeI32($l4 + 531, 0);
namespace\__storeI32($l4 + 528, 0);
$l9 = \unpack('q', \pack('e', $l28))[1];
$l29 = 0.0;
$l33 = 8;
$l1 = 1;
$l5 = 0;
goto B865;
B924:
if ((($l7 !== 2))) { goto B941; }
if (((((int)(($l29 >= (0.0)))) === 0))) { goto B941; }
$l5 = 0;
namespace\__storeI32($l4 + 531, 0);
namespace\__storeI32($l4 + 528, 0);
$l9 = \unpack('q', \pack('e', $l29))[1];
$l29 = 0.0;
$l33 = 8;
$l11 = 1;
$l1 = 2;
goto B865;
B941:
if ((($l7 !== 3))) { goto B212; }
$l9 = \unpack('q', \pack('e', $l28))[1];
$l30 = 0.0;
$l33 = 8;
$l11 = 0;
$l1 = 3;
$l5 = 0;
$l3 = 0;
$l14 = 0;
$l15 = 0;
$l31 = $l29;
goto B863;
B869:
if (((((namespace\f66(($l4 + 960) & 0xFFFFFFFF, 1231232)) & 1) === 0))) { goto B971; }
if (((((namespace\f888(($l4 + 960) & 0xFFFFFFFF, 1245032)) & 1) === 0))) { goto B971; }
if ((($l9 < 1))) { goto B978; }
namespace\f64(($l4 + 960) & 0xFFFFFFFF);
B978:
$l9 = (namespace\__loadI64($l4 + 1000));
$t261 = namespace\__loadI64($l4 + 992);
$l9 = (($l9 < -6917529027641081856)) ? (((($l9 >> 56) & 255)) & 31) : $t261;
$l10 = (\is_int($v64 = $l9 + -1) ? $v64 : namespace\__add64($l9, -1));
if (((($l9 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B867; }
namespace\f67(($l4 + 144) & 0xFFFFFFFF, ($l4 + 984) & 0xFFFFFFFF, 7, $l10);
$l9 = (namespace\__loadI64($l4 + 160));
namespace\__storeI64($l4 + 896, $l9);
namespace\__storeI64($l4 + 888, (namespace\__loadI64($l4 + 152)));
namespace\__storeI64($l4 + 880, (namespace\__loadI64($l4 + 144)));
if ((((namespace\__loadI64($l4 + 1000)) < 1))) { goto B998; }
namespace\f64(($l4 + 984) & 0xFFFFFFFF);
B998:
F1028::run(($l4 + 832) & 0xFFFFFFFF, ($l4 + 880) & 0xFFFFFFFF, 44);
if ((($l9 < 1))) { goto B1005; }
namespace\f64(($l4 + 880) & 0xFFFFFFFF);
B1005:
$l9 = (namespace\__loadI64($l4 + 848));
$l7 = (namespace\__loadI32($l4 + 832));
$l10 = (namespace\__loadI64($l4 + 840));
if ((($l10 !== 2))) { goto B970; }
F2169::run(($l4 + 904) & 0xFFFFFFFF, $l7, $l2, 0);
if ((((namespace\__loadI328U($l4 + 904)) !== 1))) { goto B970; }
$l30 = (namespace\__loadF64($l4 + 928));
$l28 = (namespace\__loadF64($l4 + 920));
$l5 = (namespace\__loadI328U($l4 + 912));
F2169::run(($l4 + 904) & 0xFFFFFFFF, ($l7 + 24) & 0xFFFFFFFF, $l2, 1);
namespace\f325($l7, 2, $l9);
if ((((namespace\__loadI328U($l4 + 904)) !== 1))) { goto B212; }
$l31 = (namespace\__loadF64($l4 + 928));
$l9 = (namespace\__loadI64($l4 + 920));
$l1 = (namespace\__loadI328U($l4 + 912));
$l7 = $l1 & 255;
$l3 = (int)(($l7 === 2));
$l14 = (int)((($l5 & 255) === 2));
$l15 = (int)(($l7 === 4));
$l10 = 0;
$l29 = 0.0;
$l33 = 5;
$l11 = 0;
goto B775;
B971:
if (((((namespace\f888(($l4 + 960) & 0xFFFFFFFF, 1231208)) & 1) === 0))) { goto B1049; }
if ((((namespace\__loadI64($l4 + 1000)) < 1))) { goto B1053; }
namespace\f64(($l4 + 984) & 0xFFFFFFFF);
$l9 = (namespace\__loadI64($l4 + 976));
$l6 = ((($l9 >> 56) & 255)) & 31;
$l10 = (namespace\__loadI64($l4 + 968));
B1053:
$l9 = (($l9 < -6917529027641081856)) ? $l6 : $l10;
$l10 = (\is_int($v64 = $l9 + -2) ? $v64 : namespace\__add64($l9, -2));
if (((($l9 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B866; }
namespace\f67(($l4 + 184) & 0xFFFFFFFF, ($l4 + 960) & 0xFFFFFFFF, 0, $l10);
$l10 = (namespace\__loadI64($l4 + 200));
namespace\__storeI64($l4 + 872, $l10);
namespace\__storeI64($l4 + 864, (namespace\__loadI64($l4 + 192)));
namespace\__storeI64($l4 + 856, (namespace\__loadI64($l4 + 184)));
if ((((namespace\__loadI64($l4 + 976)) < 1))) { goto B1076; }
namespace\f64(($l4 + 960) & 0xFFFFFFFF);
B1076:
F890::run(($l4 + 168) & 0xFFFFFFFF, ($l4 + 856) & 0xFFFFFFFF);
$l9 = (namespace\__loadI64($l4 + 176));
$l8 = (namespace\__loadI64($l4 + 168));
if ((($l10 < 1))) { goto B1087; }
namespace\f64(($l4 + 856) & 0xFFFFFFFF);
B1087:
if ((($l8 !== 1))) { goto B212; }
if (((((int)(((\unpack('e', \pack('q', $l9))[1]) >= (0.0)))) === 0))) { goto B212; }
$l11 = 0;
namespace\__storeI32($l4 + 531, 0);
namespace\__storeI32($l4 + 528, 0);
$l29 = 0.0;
$l15 = 1;
$l1 = 4;
$l5 = 0;
$l3 = 0;
$l14 = 0;
$l33 = 4;
goto B864;
B1049:
if ((($l9 < 1))) { goto B1108; }
namespace\f64(($l4 + 960) & 0xFFFFFFFF);
B1108:
$t301 = namespace\__loadF64($l2);
$t302 = namespace\__loadF64($l2 + 8);
$t303 = namespace\__loadF64($l2 + 16);
$t304 = namespace\__loadF64($l2 + 24);
$t305 = namespace\__loadF64($l2 + 40);
$t306 = namespace\__loadF64($l2 + 64);
$t307 = namespace\__loadF64($l2 + 72);
$t308 = namespace\__loadF64($l2 + 80);
$t309 = namespace\__loadF64($l2 + 88);
F1239::run(($l4 + 904) & 0xFFFFFFFF, ($l4 + 984) & 0xFFFFFFFF, $t301, $t302, $t303, $t304, $t305, $t306, $t307, $t308, $t309, 0.0, 0.0);
if ((((namespace\__loadI64($l4 + 1000)) < 1))) { goto B1123; }
namespace\f64(($l4 + 984) & 0xFFFFFFFF);
B1123:
if ((((namespace\__loadI328U($l4 + 904)) !== 1))) { goto B212; }
$l32 = (namespace\__loadF64($l4 + 920));
$l28 = (namespace\__loadF64($l4 + 912));
$l7 = (namespace\__loadI328U($l4 + 928)) & 255;
if ((($l7 !== 1))) { goto B1136; }
if (((((int)(($l28 >= (0.0)))) === 0))) { goto B1136; }
$l9 = \unpack('q', \pack('e', $l28))[1];
$l29 = 0.0;
$l11 = 0;
$l1 = 1;
$l5 = 1;
$l3 = 0;
$l14 = 0;
$l15 = 0;
$l33 = 1;
$l31 = 0.0;
$l30 = 0.0;
goto B862;
B1136:
if ((($l7 !== 2))) { goto B1156; }
if (((((int)(($l32 >= (0.0)))) === 0))) { goto B1156; }
$l9 = \unpack('q', \pack('e', $l32))[1];
$l29 = 0.0;
$l15 = 0;
$l11 = 1;
$l1 = 2;
$l5 = 2;
$l3 = 1;
$l14 = 1;
$l33 = 2;
$l31 = 0.0;
$l30 = 0.0;
$l28 = $l32;
goto B862;
B1156:
if ((($l7 !== 3))) { goto B212; }
$l9 = \unpack('q', \pack('e', $l28))[1];
$l11 = 0;
$l1 = 3;
$l5 = 3;
$l3 = 0;
$l14 = 0;
$l15 = 0;
$l33 = 3;
$l29 = $l32;
$l31 = $l32;
$l30 = $l32;
goto B862;
B970:
namespace\f325($l7, $l10, $l9);
goto B212;
B868:
namespace\f45(1262399412, 64);
namespace\__trap();
B867:
namespace\f45(1262399412, 179);
namespace\__trap();
B866:
namespace\f45(1262399412, 246);
namespace\__trap();
B865:
$l3 = 0;
$l14 = 0;
$l15 = 0;
B864:
$l31 = 0.0;
$l30 = 0.0;
B863:
$l28 = 0.0;
B862:
$l10 = $l9;
goto B775;
B777:
$l3 = 0;
$l14 = 0;
$l15 = 0;
B776:
$l31 = 0.0;
$l30 = 0.0;
$l28 = 0.0;
$l10 = 0;
B775:
namespace\__storeI32($l4 + 536, (namespace\__loadI32($l4 + 528)));
namespace\__storeI32($l4 + 539, (namespace\__loadI32($l4 + 531)));
$l7 = (F68::run(($l4 + 808) & 0xFFFFFFFF, 64, 1994294689));
namespace\__storeI328($l7 + 56, $l11);
namespace\__storeI328($l7 + 55, $l1);
namespace\__storeI328($l7 + 54, $l5);
namespace\__storeI328($l7 + 53, $l3);
namespace\__storeI328($l7 + 52, $l14);
namespace\__storeI3216($l7 + 50, 0);
namespace\__storeI328($l7 + 49, $l15);
namespace\__storeI328($l7 + 48, $l33);
namespace\__storeF64($l7 + 40, $l29);
namespace\__storeF64($l7 + 32, $l31);
namespace\__storeF64($l7 + 24, $l30);
namespace\__storeI64($l7 + 16, $l9);
namespace\__storeF64($l7 + 8, $l28);
namespace\__storeI64($l7, $l10);
namespace\__storeI32($l7 + 57, (namespace\__loadI32($l4 + 536)));
namespace\__storeI32($l7 + 60, (namespace\__loadI32($l4 + 539)));
$l7 = (namespace\f74(($l4 + 784) & 0xFFFFFFFF, 24, 1994294689));
namespace\__zero24($l7);
B212:
$l9 = $l21;
continue 1;
}
B121:
namespace\f45(1424731586, 112);
namespace\__trap();
B120:
$l10 = $l9;
B119:
if ((!(($l8 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { continue 1; }
goto B117;
B118:
$l6 = ((($l10 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN))) ? $l12 : $l10;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l10 = $l9;
if ((!(($l10 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B1267; }
$l9 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l7 = (namespace\__loadI328U($l5));
$l5 = ($l5 + 1) & 0xFFFFFFFF;
if ((($l7 !== 93))) { continue 1; }
break;
}
$l6 = (\is_int($v64 = $l9 + -1) ? $v64 : namespace\__add64($l9, -1));
B1267:
$l10 = ((($l10 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN))) ? (namespace\__add64(((\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1))), 2)) : $l6;
B117:
namespace\f67(($l4 + 280) & 0xFFFFFFFF, ($l4 + 760) & 0xFFFFFFFF, $l8, $l10);
$l9 = (namespace\__loadI64($l4 + 280));
$l8 = (namespace\__loadI64($l4 + 288));
$l6 = (namespace\__loadI64($l4 + 296));
$l7 = (namespace\f74(($l4 + 904) & 0xFFFFFFFF, 24, 2849463173));
namespace\__storeI64($l7 + 16, $l6);
namespace\__storeI64($l7 + 8, $l8);
namespace\__storeI64($l7, $l9);
continue 1;
}
B87:
$__bloodpdfEngineG0 = ($l4 + 1008) & 0xFFFFFFFF;
}
}
