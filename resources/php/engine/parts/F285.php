<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F285 {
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
$l4 = ($__bloodpdfEngineG0 - 688) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
namespace\f65(($l4 + 152) & 0xFFFFFFFF, $l2);
$l5 = (namespace\__loadI64($l4 + 168));
namespace\__storeI64($l4 + 656, $l5);
$l6 = (namespace\__loadI64($l4 + 160));
namespace\__storeI64($l4 + 648, $l6);
namespace\__storeI32($l4 + 644, (namespace\__loadI32($l4 + 156)));
$l2 = (namespace\__loadI32($l4 + 152));
namespace\__storeI32($l4 + 640, $l2);
$l7 = (int)(($l5 < -6917529027641081856));
$l6 = ($l7) ? (((($l5 >> 56) & 255)) & 31) : $l6;
if ((((4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B33; }
if ((($l5 < 1))) { goto B38; }
namespace\f64(($l4 + 640) & 0xFFFFFFFF);
B38:
namespace\__store24($l0 + 8, 0, 27, 1050721);
goto B32;
B33:
if ((($l6 === 5))) { goto B54; }
$t7 = namespace\__loadI328S(((((($l5 < -6917529027641081856)) ? (($l4 + 640) & 0xFFFFFFFF) : $l2) + 5) & 0xFFFFFFFF));
if (((($t7 >= 0x80000000 ? $t7 - 0x100000000 : $t7) <= namespace\__s32(4294967231)))) { goto B53; }
B54:
namespace\__storeI64($l4 + 192, -5764607523034234880);
namespace\__storeI64($l4 + 184, 5);
namespace\__storeI32($l4 + 180, 0);
namespace\__storeI32($l4 + 176, ($l7) ? (($l4 + 640) & 0xFFFFFFFF) : $l2);
if (((F299::run(($l4 + 176) & 0xFFFFFFFF, 1225784)) & 1)) { goto B65; }
if ((((namespace\__loadI64($l4 + 656)) < 1))) { goto B69; }
namespace\f64(($l4 + 640) & 0xFFFFFFFF);
B69:
namespace\__store24($l0 + 8, 0, 29, 1087371);
goto B32;
B65:
$l8 = ($l0 + 16) & 0xFFFFFFFF;
$l9 = ($l0 + 8) & 0xFFFFFFFF;
$l6 = 5;
$l10 = (namespace\__loadI64($l4 + 656));
$t14 = namespace\__loadI64($l4 + 648);
$l2 = (int)(($l10 < -6917529027641081856));
$l11 = ($l2) ? (((($l10 >> 56) & 255)) & 31) : $t14;
$l5 = (((5 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN))) ? $l11 : 5;
$t15 = namespace\__loadI32($l4 + 640);
$l7 = ($l2) ? (($l4 + 640) & 0xFFFFFFFF) : $t15;
$l2 = ($l7 + 5) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === $l6))) { goto B94; }
if ((((namespace\__loadI328U($l2)) === 44))) { goto B93; }
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
continue 1;
}
B94:
if ((($l10 < 1))) { goto B107; }
namespace\f64(($l4 + 640) & 0xFFFFFFFF);
B107:
namespace\__store24($l0 + 8, 0, 41, 1053282);
goto B32;
B93:
namespace\__storeI64($l4 + 336, $l11);
namespace\__storeI32($l4 + 332, 0);
namespace\__storeI32($l4 + 328, $l7);
namespace\__storeI64($l4 + 344, (($l10 === 0)) ? 0 : -5764607523034234880);
namespace\f521(($l4 + 128) & 0xFFFFFFFF, ($l4 + 328) & 0xFFFFFFFF, 5, $l6, 0, 3903768239);
$l10 = (namespace\__loadI64($l4 + 128));
namespace\__storeI64($l4 + 616, $l10);
$l5 = (namespace\__loadI64($l4 + 144));
namespace\__storeI64($l4 + 632, $l5);
$l11 = (namespace\__loadI64($l4 + 136));
namespace\__storeI64($l4 + 624, $l11);
namespace\__storeI64($l4 + 368, $l5);
namespace\__storeI64($l4 + 352, $l10);
namespace\__storeI64($l4 + 360, $l11);
if ((($l5 > 0))) { goto B136; }
if ((($l5 !== -5764607523034234880))) { goto B135; }
B136:
namespace\f73(($l4 + 352) & 0xFFFFFFFF);
B135:
if ((($l5 < 1))) { goto B144; }
namespace\f64(($l4 + 616) & 0xFFFFFFFF);
B144:
F670::run(($l4 + 104) & 0xFFFFFFFF, ($l4 + 352) & 0xFFFFFFFF);
namespace\__storeI64($l4 + 608, (namespace\__loadI64($l4 + 120)));
namespace\__storeI64($l4 + 600, (namespace\__loadI64($l4 + 112)));
namespace\__storeI64($l4 + 592, (namespace\__loadI64($l4 + 104)));
if ((((namespace\__loadI64($l4 + 368)) < 1))) { goto B156; }
namespace\f64(($l4 + 352) & 0xFFFFFFFF);
B156:
$l12 = 0;
namespace\__storeI32($l4 + 308, 0);
$l5 = 0;
$l10 = (namespace\__loadI64($l4 + 656));
namespace\__storeI64($l4 + 320, (($l10 === 0)) ? 0 : -5764607523034234880);
$t32 = namespace\__loadI32($l4 + 640);
$l2 = (int)(($l10 < -6917529027641081856));
namespace\__storeI32($l4 + 304, ($l2) ? (($l4 + 640) & 0xFFFFFFFF) : $t32);
$t33 = namespace\__loadI64($l4 + 648);
$l10 = ($l2) ? (((($l10 >> 56) & 255)) & 31) : $t33;
namespace\__storeI64($l4 + 312, $l10);
namespace\f521(($l4 + 80) & 0xFFFFFFFF, ($l4 + 304) & 0xFFFFFFFF, (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1)), $l10, 1, 3903768239);
namespace\__store24($l4 + 544, 0, 10, 1054785);
$l13 = (namespace\__loadI64($l4 + 96));
namespace\__storeI64($l4 + 584, $l13);
$l14 = (namespace\__loadI64($l4 + 88));
namespace\__storeI64($l4 + 576, $l14);
namespace\__storeI32($l4 + 572, (namespace\__loadI32($l4 + 84)));
$l15 = (namespace\__loadI32($l4 + 80));
namespace\__storeI32($l4 + 568, $l15);
F1236::run(($l4 + 520) & 0xFFFFFFFF, ($l4 + 592) & 0xFFFFFFFF, 59);
if ((((namespace\__loadI64($l4 + 608)) < 1))) { goto B191; }
namespace\f64(($l4 + 592) & 0xFFFFFFFF);
B191:
$l16 = (namespace\__loadI32($l4 + 520));
$l11 = (namespace\__loadI64($l4 + 528));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l2 = ($l16 + (namespace\__mul32((($l5 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === $l5))) { goto B204; }
namespace\f65(($l4 + 56) & 0xFFFFFFFF, $l2);
$l6 = (namespace\__loadI64($l4 + 72));
namespace\__storeI64($l4 + 512, $l6);
$l10 = (namespace\__loadI64($l4 + 64));
namespace\__storeI64($l4 + 504, $l10);
namespace\__storeI32($l4 + 500, (namespace\__loadI32($l4 + 60)));
$l7 = (namespace\__loadI32($l4 + 56));
namespace\__storeI32($l4 + 496, $l7);
$l17 = (int)(($l6 < -6917529027641081856));
$l10 = ($l17) ? (((($l6 >> 56) & 255)) & 31) : $l10;
if (((((int)(($l5 === 0))) === 0))) { goto B225; }
if ((($l10 === 0))) { goto B224; }
if ((((namespace\__loadI64($l4 + 560)) < 1))) { goto B230; }
namespace\f64(($l4 + 544) & 0xFFFFFFFF);
B230:
namespace\__storeI64($l4 + 560, (namespace\__loadI64($l4 + 512)));
namespace\__storeI64($l4 + 552, (namespace\__loadI64($l4 + 504)));
namespace\__storeI64($l4 + 544, (namespace\__loadI64($l4 + 496)));
goto B223;
B225:
if ((($l10 !== 6))) { goto B244; }
$l12 = ((int)(((namespace\f21(($l17) ? (($l4 + 496) & 0xFFFFFFFF) : $l7, 1088052, 6)) === 0))) | $l12;
B244:
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
if ((($l6 < 1))) { continue 2; }
namespace\f64(($l4 + 496) & 0xFFFFFFFF);
continue 2;
B224:
if ((($l6 < 1))) { goto B223; }
namespace\f64(($l4 + 496) & 0xFFFFFFFF);
B223:
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l2 = ($l2 + 24) & 0xFFFFFFFF;
continue 1;
}
B204:
break;
}
$t58 = namespace\__loadI64($l4 + 536);
namespace\f344($l16, $l11, $t58);
if (($l12 & 1)) { goto B52; }
$l2 = (int)(($l13 < -6917529027641081856));
$l10 = ($l2) ? (((($l13 >> 56) & 255)) & 31) : $l14;
namespace\f97(($l4 + 200) & 0xFFFFFFFF, $l10);
$l7 = ($l2) ? (($l4 + 568) & 0xFFFFFFFF) : $l15;
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l5 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B276; }
$l6 = 1;
$l17 = ($l7 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l2 = (namespace\__loadI328U($l17));
if ((($l2 !== 37))) { goto B282; }
$l2 = 37;
$l11 = (\is_int($v64 = $l5 + 2) ? $v64 : namespace\__add64($l5, 2));
if ((!(($l11 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B282; }
$l17 = (F1237::run((namespace\__loadI328U((($l17 + 1) & 0xFFFFFFFF)))));
$l16 = (F1237::run((namespace\__loadI328U((($l7 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF)))));
if (((namespace\__s32(($l17 | $l16)) < namespace\__s32(0)))) { goto B282; }
$l2 = $l16 | (($l17 << (4 & 31)) & 0xFFFFFFFF);
$l6 = 3;
B282:
namespace\f99(($l4 + 200) & 0xFFFFFFFF, $l2);
$l5 = (\is_int($v64 = $l6 + $l5) ? $v64 : namespace\__add64($l6, $l5));
continue 1;
}
B276:
$l6 = (namespace\__loadI64($l4 + 216));
$l5 = (namespace\__loadI64($l4 + 208));
$l2 = (namespace\__loadI32($l4 + 204));
$l7 = (namespace\__loadI32($l4 + 200));
if ((((namespace\__loadI64($l4 + 656)) < 1))) { goto B50; }
goto B51;
B53:
namespace\f52(1951884119, 16);
namespace\__trap();
B52:
$l11 = (($l13 < -6917529027641081856)) ? (((($l13 >> 56) & 255)) & 31) : $l14;
namespace\f97(($l4 + 200) & 0xFFFFFFFF, namespace\__add64((namespace\__shru64(((\is_int($v64 = $l11 * 3) ? $v64 : namespace\__mul64($l11, 3))), 2)), 4));
namespace\f78(($l4 + 32) & 0xFFFFFFFF, 0, 0, 0, 4, 256, 0, 3845529395);
namespace\__storeI64($l4 + 672, 0);
namespace\__storeI32($l4 + 668, 0);
namespace\__storeI64($l4 + 680, (namespace\__loadI64($l4 + 48)));
namespace\__storeI6432($l4 + 664, (namespace\__loadI64($l4 + 32)));
$l2 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 !== 256))) { goto B336; }
$l5 = 0;
$l6 = (namespace\__loadI64($l4 + 672));
$l7 = (namespace\__loadI32($l4 + 664));
$l18 = (($l13 < -6917529027641081856)) ? (($l4 + 568) & 0xFFFFFFFF) : $l15;
$l2 = $l18;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l10 = (\is_int($v64 = $l5 + 4) ? $v64 : namespace\__add64($l5, 4));
if (((($l11 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B352; }
$l17 = (namespace\__loadI328U($l2));
if ((!(($l17 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B346; }
$l16 = (namespace\__loadI328U((($l2 + 1) & 0xFFFFFFFF)));
if ((!(($l16 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B347; }
$l12 = (namespace\__loadI328U((($l2 + 2) & 0xFFFFFFFF)));
if ((!(($l12 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B348; }
$l15 = (namespace\__loadI328U((($l2 + 3) & 0xFFFFFFFF)));
if ((!(($l15 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B349; }
$l16 = (namespace\__loadI32((($l7 + (($l16 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l17 = (namespace\__loadI32((($l7 + (($l17 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l12 = (namespace\__loadI32((($l7 + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l15 = (namespace\__loadI32((($l7 + (($l15 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if (((((($l16 | $l17) | $l12) | $l15) <= 63))) { goto B374; }
if (((((int)(((namespace\__loadI64($l4 + 680)) === 0))) === 0))) { goto B351; }
goto B350;
B374:
$t96 = (($l16 << (12 & 31)) & 0xFFFFFFFF) | (($l17 << (18 & 31)) & 0xFFFFFFFF);
$l17 = ($l12 << (6 & 31)) & 0xFFFFFFFF;
$l16 = $t96 | $l17;
namespace\f99(($l4 + 200) & 0xFFFFFFFF, $l16 >> (16 & 31));
namespace\f99(($l4 + 200) & 0xFFFFFFFF, $l16 >> (8 & 31));
namespace\f99(($l4 + 200) & 0xFFFFFFFF, $l15 | $l17);
$l2 = ($l2 + 4) & 0xFFFFFFFF;
$l5 = $l10;
continue 1;
}
B352:
if ((((namespace\__loadI64($l4 + 680)) === 0))) { goto B350; }
B351:
namespace\f85($l7);
B350:
$l6 = ((($l5 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN))) ? $l11 : $l5;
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
if ((($l6 === $l5))) { goto B418; }
$l17 = (namespace\__loadI328U($l2));
$l7 = ($l17 + 4294967287) & 0xFFFFFFFF;
if ((($l7 > 23))) { goto B417; }
if ((((((1 << ($l7 & 31)) & 0xFFFFFFFF) & 8388627) === 0))) { goto B417; }
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l2 = ($l2 + 1) & 0xFFFFFFFF;
continue 1;
}
B418:
$l6 = (namespace\__loadI64($l4 + 216));
$l5 = (namespace\__loadI64($l4 + 208));
$l2 = (namespace\__loadI32($l4 + 204));
$l7 = (namespace\__loadI32($l4 + 200));
if ((((namespace\__loadI64($l4 + 656)) >= 1))) { goto B51; }
goto B50;
B417:
if ((($l17 !== 61))) { goto B448; }
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l16 = 1;
continue 1;
B448:
break;
}
if (((($l16 & 1) === 0))) { goto B459; }
$l5 = 34;
$l2 = 1056887;
if (((((int)(((namespace\__loadI64($l4 + 216)) === 0))) === 0))) { goto B458; }
goto B49;
B459:
$l2 = (F1238::run($l17));
if (((($l2 >= 0x80000000 ? $l2 - 0x100000000 : $l2) > namespace\__s32(4294967295)))) { goto B457; }
$l5 = 24;
$l2 = 1053633;
if ((((namespace\__loadI64($l4 + 216)) === 0))) { goto B49; }
B458:
namespace\f85((namespace\__loadI6432U($l4 + 200)));
goto B49;
B457:
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l12 = $l2 | (($l12 << (6 & 31)) & 0xFFFFFFFF);
$l2 = ($l15 + 6) & 0xFFFFFFFF;
if ((($l2 < 8))) { continue 1; }
$l2 = ($l15 + 4294967294) & 0xFFFFFFFF;
namespace\f99(($l4 + 200) & 0xFFFFFFFF, $l12 >> ($l2 & 31));
continue 1;
}
B349:
namespace\f48(1922764697, 76);
namespace\__trap();
B348:
namespace\f48(1922764697, 67);
namespace\__trap();
B347:
namespace\f48(1922764697, 58);
namespace\__trap();
B346:
namespace\f48(1922764697, 51);
namespace\__trap();
B336:
$l7 = (F1238::run($l2));
namespace\__storeI32((namespace\f74(($l4 + 664) & 0xFFFFFFFF, 4, 3845529395)), ((($l7 >= 0x80000000 ? $l7 - 0x100000000 : $l7) < namespace\__s32(0))) ? 64 : $l7);
$l2 = ($l2 + 1) & 0xFFFFFFFF;
continue 1;
}
B51:
namespace\f64(($l4 + 640) & 0xFFFFFFFF);
B50:
$t122 = (namespace\f63(1220336, ($l4 + 544) & 0xFFFFFFFF));
if ($t122 === 0) { goto B534; } elseif ($t122 === 1) { goto B533; } elseif ($t122 === 2) { goto B533; } elseif ($t122 === 3) { goto B532; } elseif ($t122 === 4) { goto B532; } elseif ($t122 === 5) { goto B531; } elseif ($t122 === 6) { goto B529; } elseif ($t122 === 7) { goto B527; } elseif ($t122 === 8) { goto B528; } elseif ($t122 === 9) { goto B526; } elseif ($t122 === 10) { goto B525; } elseif ($t122 === 11) { goto B524; } elseif ($t122 === 12) { goto B523; } elseif ($t122 === 13) { goto B522; } elseif ($t122 === 14) { goto B521; } else { goto B520; }
B534:
$l2 = (($l5 === 0)) ? 1298688 : $l7;
F1239::run(($l4 + 200) & 0xFFFFFFFF, $l1, $l2, $l5, $l3);
if (((namespace\__loadI328U($l4 + 200)))) { goto B530; }
namespace\__copy($__bloodpdfEngineM, ($l4 + 376) & 0xFFFFFFFF, ($l4 + 208) & 0xFFFFFFFF, 96);
goto B515;
B533:
$l2 = (($l5 === 0)) ? 1298688 : $l7;
F1240::run(($l4 + 200) & 0xFFFFFFFF, $l1, $l2, $l5);
if (((namespace\__loadI328U($l4 + 200)))) { goto B530; }
namespace\__copy($__bloodpdfEngineM, ($l4 + 376) & 0xFFFFFFFF, ($l4 + 208) & 0xFFFFFFFF, 96);
goto B515;
B532:
$l2 = (($l5 === 0)) ? 1298688 : $l7;
F1241::run(($l4 + 200) & 0xFFFFFFFF, $l1, $l2, $l5);
if (((namespace\__loadI328U($l4 + 200)))) { goto B530; }
namespace\__copy($__bloodpdfEngineM, ($l4 + 376) & 0xFFFFFFFF, ($l4 + 208) & 0xFFFFFFFF, 96);
goto B515;
B531:
$l2 = (($l5 === 0)) ? 1298688 : $l7;
F1242::run(($l4 + 200) & 0xFFFFFFFF, $l1, $l2, $l5);
if (((namespace\__loadI328U($l4 + 200)))) { goto B530; }
namespace\__copy($__bloodpdfEngineM, ($l4 + 376) & 0xFFFFFFFF, ($l4 + 208) & 0xFFFFFFFF, 96);
goto B515;
B530:
$l10 = (namespace\__loadI64($l4 + 216));
$l17 = (namespace\__loadI32($l4 + 212));
$l16 = (namespace\__loadI32($l4 + 208));
$l11 = (namespace\__loadI64($l4 + 224));
namespace\__storeI64($l4 + 488, $l11);
namespace\__storeI64($l4 + 480, $l10);
namespace\__storeI32($l4 + 476, $l17);
namespace\__storeI32($l4 + 472, $l16);
if (((((F1243::run($l2, $l5)) & 1) === 0))) { goto B584; }
if ((($l11 < 1))) { goto B588; }
namespace\f64(($l4 + 472) & 0xFFFFFFFF);
B588:
F1244::run(($l4 + 200) & 0xFFFFFFFF, $l1, $l2, $l5, $l3);
$l2 = ($l4 + 208) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l4 + 200)))) { goto B583; }
namespace\__copy($__bloodpdfEngineM, ($l4 + 376) & 0xFFFFFFFF, $l2, 96);
goto B515;
B584:
if ((($l6 === 0))) { goto B601; }
namespace\f85($l7);
B601:
if ((((namespace\__loadI64($l4 + 560)) < 1))) { goto B606; }
namespace\f64(($l4 + 544) & 0xFFFFFFFF);
B606:
namespace\__storeI64($l9 + 16, (namespace\__loadI64($l4 + 488)));
namespace\__storeI64($l9 + 8, (namespace\__loadI64($l4 + 480)));
namespace\__storeI64($l9, (namespace\__loadI64($l4 + 472)));
goto B32;
B583:
namespace\__storeI64($l9 + 16, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l9 + 8, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l9, (namespace\__loadI64($l2)));
if ((($l6 === 0))) { goto B626; }
namespace\f85($l7);
B626:
$l2 = 1;
if ((((namespace\__loadI64($l4 + 560)) < 1))) { goto B31; }
namespace\f64(($l4 + 544) & 0xFFFFFFFF);
goto B31;
B529:
if ((((namespace\__loadI64($l4 + 560)) < 1))) { goto B516; }
goto B517;
B528:
if ((((namespace\__loadI64($l4 + 560)) < 1))) { goto B518; }
goto B519;
B527:
if ((((namespace\__loadI64($l4 + 560)) >= 1))) { goto B517; }
goto B516;
B526:
if ((((namespace\__loadI64($l4 + 560)) >= 1))) { goto B519; }
goto B518;
B525:
if ((((namespace\__loadI64($l4 + 560)) >= 1))) { goto B519; }
goto B518;
B524:
if ((((namespace\__loadI64($l4 + 560)) >= 1))) { goto B519; }
goto B518;
B523:
if ((((namespace\__loadI64($l4 + 560)) >= 1))) { goto B519; }
goto B518;
B522:
if ((((namespace\__loadI64($l4 + 560)) >= 1))) { goto B519; }
goto B518;
B521:
if ((((namespace\__loadI64($l4 + 560)) >= 1))) { goto B519; }
goto B518;
B520:
$l17 = (($l5 === 0)) ? 1298688 : $l7;
if (((((F1243::run($l17, $l5)) & 1) === 0))) { goto B683; }
if ((((namespace\__loadI64($l4 + 560)) < 1))) { goto B688; }
namespace\f64(($l4 + 544) & 0xFFFFFFFF);
B688:
F1244::run(($l4 + 200) & 0xFFFFFFFF, $l1, $l17, $l5, $l3);
$l2 = ($l4 + 208) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l4 + 200)))) { goto B696; }
namespace\__copy($__bloodpdfEngineM, $l8, $l2, 96);
if ((($l6 === 0))) { goto B701; }
namespace\f85($l7);
B701:
$l2 = 0;
namespace\__storeI328($l9, 0);
goto B31;
B696:
namespace\__storeI64($l9 + 16, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l9 + 8, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l9, (namespace\__loadI64($l2)));
$l2 = 1;
if ((($l6 === 0))) { goto B31; }
namespace\f85($l7);
goto B31;
B683:
namespace\__storeI328($l0 + 8, 3);
namespace\__storeI64($l8, (namespace\__loadI64($l4 + 544)));
namespace\__storeI64($l8 + 8, (namespace\__loadI64($l4 + 552)));
namespace\__storeI64($l8 + 16, (namespace\__loadI64($l4 + 560)));
namespace\__storeI64($l0 + 56, $l6);
namespace\__storeI64($l0 + 48, $l5);
namespace\__storeI32($l0 + 44, $l2);
namespace\__storeI32($l0 + 40, $l7);
$l2 = 0;
goto B31;
B519:
namespace\f64(($l4 + 544) & 0xFFFFFFFF);
B518:
namespace\__storeI64($l0 + 32, $l6);
namespace\__storeI64($l0 + 24, $l5);
namespace\__storeI32($l0 + 20, $l2);
namespace\__storeI32($l0 + 16, $l7);
namespace\__storeI328($l0 + 8, 2);
$l2 = 0;
goto B31;
B517:
namespace\f64(($l4 + 544) & 0xFFFFFFFF);
B516:
F639::run(($l4 + 8) & 0xFFFFFFFF, (($l5 === 0)) ? 1298688 : $l7, $l5);
$l2 = (namespace\__loadI32($l4 + 8));
$l17 = (namespace\__loadI32($l4 + 12));
$l5 = (namespace\__loadI64($l4 + 16));
namespace\__storeI64($l0 + 32, (namespace\__loadI64($l4 + 24)));
namespace\__storeI64($l0 + 24, $l5);
namespace\__storeI32($l0 + 20, $l17);
namespace\__storeI32($l0 + 16, $l2);
if ((($l6 === 0))) { goto B760; }
namespace\f85($l7);
B760:
namespace\__storeI328($l9, 1);
$l2 = 0;
goto B31;
B515:
if ((($l6 === 0))) { goto B769; }
namespace\f85($l7);
B769:
if ((((namespace\__loadI64($l4 + 560)) < 1))) { goto B774; }
namespace\f64(($l4 + 544) & 0xFFFFFFFF);
B774:
$l2 = 0;
namespace\__storeI328($l9, 0);
namespace\__copy($__bloodpdfEngineM, $l8, ($l4 + 376) & 0xFFFFFFFF, 96);
goto B31;
B49:
namespace\__store24($l0 + 8, 0, $l5, $l2);
if ((((namespace\__loadI64($l4 + 560)) < 1))) { goto B789; }
namespace\f64(($l4 + 544) & 0xFFFFFFFF);
B789:
$l2 = 1;
if ((((namespace\__loadI64($l4 + 656)) < 1))) { goto B31; }
namespace\f64(($l4 + 640) & 0xFFFFFFFF);
goto B31;
B32:
$l2 = 1;
B31:
namespace\__storeI328($l0, $l2);
$__bloodpdfEngineG0 = ($l4 + 688) & 0xFFFFFFFF;
}
}
