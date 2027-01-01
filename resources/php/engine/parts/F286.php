<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F286 {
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
if (((F300::run(($l4 + 176) & 0xFFFFFFFF, 1225616)) & 1)) { goto B65; }
if ((((namespace\__loadI64($l4 + 656)) < 1))) { goto B69; }
namespace\f64(($l4 + 640) & 0xFFFFFFFF);
B69:
namespace\__store24($l0 + 8, 0, 29, 1087763);
goto B32;
B65:
$l8 = (namespace\__loadI64($l4 + 656));
$t14 = namespace\__loadI64($l4 + 648);
$l2 = (int)(($l8 < -6917529027641081856));
$l9 = ($l2) ? (((($l8 >> 56) & 255)) & 31) : $t14;
if ((((16777216 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B83; }
$l10 = ($l0 + 16) & 0xFFFFFFFF;
$l11 = ($l0 + 8) & 0xFFFFFFFF;
$l6 = 5;
$l5 = (((5 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN))) ? $l9 : 5;
$t16 = namespace\__loadI32($l4 + 640);
$l7 = ($l2) ? (($l4 + 640) & 0xFFFFFFFF) : $t16;
$l2 = ($l7 + 5) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === $l6))) { goto B82; }
if ((((namespace\__loadI328U($l2)) === 44))) { goto B81; }
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
continue 1;
}
B83:
if ((($l8 < 1))) { goto B110; }
namespace\f64(($l4 + 640) & 0xFFFFFFFF);
B110:
namespace\__store24($l0 + 8, 0, 33, 1051572);
goto B32;
B82:
if ((($l8 < 1))) { goto B121; }
namespace\f64(($l4 + 640) & 0xFFFFFFFF);
B121:
namespace\__store24($l0 + 8, 0, 41, 1053481);
goto B32;
B81:
namespace\__storeI64($l4 + 336, $l9);
namespace\__storeI32($l4 + 332, 0);
namespace\__storeI32($l4 + 328, $l7);
namespace\__storeI64($l4 + 344, (($l8 === 0)) ? 0 : -5764607523034234880);
namespace\f581(($l4 + 128) & 0xFFFFFFFF, ($l4 + 328) & 0xFFFFFFFF, 5, $l6, 0, 3903768239);
$l8 = (namespace\__loadI64($l4 + 128));
namespace\__storeI64($l4 + 616, $l8);
$l5 = (namespace\__loadI64($l4 + 144));
namespace\__storeI64($l4 + 632, $l5);
$l9 = (namespace\__loadI64($l4 + 136));
namespace\__storeI64($l4 + 624, $l9);
namespace\__storeI64($l4 + 368, $l5);
namespace\__storeI64($l4 + 352, $l8);
namespace\__storeI64($l4 + 360, $l9);
if ((($l5 > 0))) { goto B150; }
if ((($l5 !== -5764607523034234880))) { goto B149; }
B150:
namespace\f73(($l4 + 352) & 0xFFFFFFFF);
B149:
if ((($l5 < 1))) { goto B158; }
namespace\f64(($l4 + 616) & 0xFFFFFFFF);
B158:
F884::run(($l4 + 104) & 0xFFFFFFFF, ($l4 + 352) & 0xFFFFFFFF);
namespace\__storeI64($l4 + 608, (namespace\__loadI64($l4 + 120)));
namespace\__storeI64($l4 + 600, (namespace\__loadI64($l4 + 112)));
namespace\__storeI64($l4 + 592, (namespace\__loadI64($l4 + 104)));
if ((((namespace\__loadI64($l4 + 368)) < 1))) { goto B170; }
namespace\f64(($l4 + 352) & 0xFFFFFFFF);
B170:
$l12 = 0;
namespace\__storeI32($l4 + 308, 0);
$l5 = 0;
$l8 = (namespace\__loadI64($l4 + 656));
namespace\__storeI64($l4 + 320, (($l8 === 0)) ? 0 : -5764607523034234880);
$t34 = namespace\__loadI32($l4 + 640);
$l2 = (int)(($l8 < -6917529027641081856));
namespace\__storeI32($l4 + 304, ($l2) ? (($l4 + 640) & 0xFFFFFFFF) : $t34);
$t35 = namespace\__loadI64($l4 + 648);
$l8 = ($l2) ? (((($l8 >> 56) & 255)) & 31) : $t35;
namespace\__storeI64($l4 + 312, $l8);
namespace\f581(($l4 + 80) & 0xFFFFFFFF, ($l4 + 304) & 0xFFFFFFFF, (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1)), $l8, 1, 3903768239);
namespace\__store24($l4 + 544, 0, 10, 1054984);
$l13 = (namespace\__loadI64($l4 + 96));
namespace\__storeI64($l4 + 584, $l13);
$l14 = (namespace\__loadI64($l4 + 88));
namespace\__storeI64($l4 + 576, $l14);
namespace\__storeI32($l4 + 572, (namespace\__loadI32($l4 + 84)));
$l15 = (namespace\__loadI32($l4 + 80));
namespace\__storeI32($l4 + 568, $l15);
F1236::run(($l4 + 520) & 0xFFFFFFFF, ($l4 + 592) & 0xFFFFFFFF, 59);
if ((((namespace\__loadI64($l4 + 608)) < 1))) { goto B205; }
namespace\f64(($l4 + 592) & 0xFFFFFFFF);
B205:
$l16 = (namespace\__loadI32($l4 + 520));
$l9 = (namespace\__loadI64($l4 + 528));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l2 = ($l16 + (namespace\__mul32((($l5 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === $l5))) { goto B218; }
namespace\f65(($l4 + 56) & 0xFFFFFFFF, $l2);
$l6 = (namespace\__loadI64($l4 + 72));
namespace\__storeI64($l4 + 512, $l6);
$l8 = (namespace\__loadI64($l4 + 64));
namespace\__storeI64($l4 + 504, $l8);
namespace\__storeI32($l4 + 500, (namespace\__loadI32($l4 + 60)));
$l7 = (namespace\__loadI32($l4 + 56));
namespace\__storeI32($l4 + 496, $l7);
$l17 = (int)(($l6 < -6917529027641081856));
$l8 = ($l17) ? (((($l6 >> 56) & 255)) & 31) : $l8;
if (((((int)(($l5 === 0))) === 0))) { goto B239; }
if ((($l8 === 0))) { goto B238; }
if ((((namespace\__loadI64($l4 + 560)) < 1))) { goto B244; }
namespace\f64(($l4 + 544) & 0xFFFFFFFF);
B244:
namespace\__storeI64($l4 + 560, (namespace\__loadI64($l4 + 512)));
namespace\__storeI64($l4 + 552, (namespace\__loadI64($l4 + 504)));
namespace\__storeI64($l4 + 544, (namespace\__loadI64($l4 + 496)));
goto B237;
B239:
if ((($l8 !== 6))) { goto B258; }
$l12 = ((int)(((namespace\f21(($l17) ? (($l4 + 496) & 0xFFFFFFFF) : $l7, 1088444, 6)) === 0))) | $l12;
B258:
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
if ((($l6 < 1))) { continue 2; }
namespace\f64(($l4 + 496) & 0xFFFFFFFF);
continue 2;
B238:
if ((($l6 < 1))) { goto B237; }
namespace\f64(($l4 + 496) & 0xFFFFFFFF);
B237:
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l2 = ($l2 + 24) & 0xFFFFFFFF;
continue 1;
}
B218:
break;
}
$t60 = namespace\__loadI64($l4 + 536);
namespace\f346($l16, $l9, $t60);
if (($l12 & 1)) { goto B52; }
$l2 = (int)(($l13 < -6917529027641081856));
$l8 = ($l2) ? (((($l13 >> 56) & 255)) & 31) : $l14;
namespace\f97(($l4 + 200) & 0xFFFFFFFF, $l8);
$l7 = ($l2) ? (($l4 + 568) & 0xFFFFFFFF) : $l15;
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l5 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B290; }
$l6 = 1;
$l17 = ($l7 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l2 = (namespace\__loadI328U($l17));
if ((($l2 !== 37))) { goto B296; }
$l2 = 37;
$l9 = (\is_int($v64 = $l5 + 2) ? $v64 : namespace\__add64($l5, 2));
if ((!(($l9 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B296; }
$l17 = (F1237::run((namespace\__loadI328U((($l17 + 1) & 0xFFFFFFFF)))));
$l16 = (F1237::run((namespace\__loadI328U((($l7 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF)))));
if (((namespace\__s32(($l17 | $l16)) < namespace\__s32(0)))) { goto B296; }
$l2 = $l16 | (($l17 << (4 & 31)) & 0xFFFFFFFF);
$l6 = 3;
B296:
namespace\f99(($l4 + 200) & 0xFFFFFFFF, $l2);
$l5 = (\is_int($v64 = $l6 + $l5) ? $v64 : namespace\__add64($l6, $l5));
continue 1;
}
B290:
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
$l9 = (($l13 < -6917529027641081856)) ? (((($l13 >> 56) & 255)) & 31) : $l14;
namespace\f97(($l4 + 200) & 0xFFFFFFFF, namespace\__add64((namespace\__shru64(((\is_int($v64 = $l9 * 3) ? $v64 : namespace\__mul64($l9, 3))), 2)), 4));
namespace\f78(($l4 + 32) & 0xFFFFFFFF, 0, 0, 0, 4, 256, 0, 3845529395);
namespace\__storeI64($l4 + 672, 0);
namespace\__storeI32($l4 + 668, 0);
namespace\__storeI64($l4 + 680, (namespace\__loadI64($l4 + 48)));
namespace\__storeI6432($l4 + 664, (namespace\__loadI64($l4 + 32)));
$l2 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 !== 256))) { goto B350; }
$l5 = 0;
$l6 = (namespace\__loadI64($l4 + 672));
$l7 = (namespace\__loadI32($l4 + 664));
$l18 = (($l13 < -6917529027641081856)) ? (($l4 + 568) & 0xFFFFFFFF) : $l15;
$l2 = $l18;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l8 = (\is_int($v64 = $l5 + 4) ? $v64 : namespace\__add64($l5, 4));
if (((($l9 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B366; }
$l17 = (namespace\__loadI328U($l2));
if ((!(($l17 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B360; }
$l16 = (namespace\__loadI328U((($l2 + 1) & 0xFFFFFFFF)));
if ((!(($l16 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B361; }
$l12 = (namespace\__loadI328U((($l2 + 2) & 0xFFFFFFFF)));
if ((!(($l12 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B362; }
$l15 = (namespace\__loadI328U((($l2 + 3) & 0xFFFFFFFF)));
if ((!(($l15 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B363; }
$l16 = (namespace\__loadI32((($l7 + (($l16 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l17 = (namespace\__loadI32((($l7 + (($l17 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l12 = (namespace\__loadI32((($l7 + (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l15 = (namespace\__loadI32((($l7 + (($l15 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if (((((($l16 | $l17) | $l12) | $l15) <= 63))) { goto B388; }
if (((((int)(((namespace\__loadI64($l4 + 680)) === 0))) === 0))) { goto B365; }
goto B364;
B388:
$t98 = (($l16 << (12 & 31)) & 0xFFFFFFFF) | (($l17 << (18 & 31)) & 0xFFFFFFFF);
$l17 = ($l12 << (6 & 31)) & 0xFFFFFFFF;
$l16 = $t98 | $l17;
namespace\f99(($l4 + 200) & 0xFFFFFFFF, $l16 >> (16 & 31));
namespace\f99(($l4 + 200) & 0xFFFFFFFF, $l16 >> (8 & 31));
namespace\f99(($l4 + 200) & 0xFFFFFFFF, $l15 | $l17);
$l2 = ($l2 + 4) & 0xFFFFFFFF;
$l5 = $l8;
continue 1;
}
B366:
if ((((namespace\__loadI64($l4 + 680)) === 0))) { goto B364; }
B365:
namespace\f85($l7);
B364:
$l6 = ((($l5 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN))) ? $l9 : $l5;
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
if ((($l6 === $l5))) { goto B432; }
$l17 = (namespace\__loadI328U($l2));
$l7 = ($l17 + 4294967287) & 0xFFFFFFFF;
if ((($l7 > 23))) { goto B431; }
if ((((((1 << ($l7 & 31)) & 0xFFFFFFFF) & 8388627) === 0))) { goto B431; }
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l2 = ($l2 + 1) & 0xFFFFFFFF;
continue 1;
}
B432:
$l6 = (namespace\__loadI64($l4 + 216));
$l5 = (namespace\__loadI64($l4 + 208));
$l2 = (namespace\__loadI32($l4 + 204));
$l7 = (namespace\__loadI32($l4 + 200));
if ((((namespace\__loadI64($l4 + 656)) >= 1))) { goto B51; }
goto B50;
B431:
if ((($l17 !== 61))) { goto B462; }
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l16 = 1;
continue 1;
B462:
break;
}
if (((($l16 & 1) === 0))) { goto B473; }
$l5 = 34;
$l2 = 1057086;
if (((((int)(((namespace\__loadI64($l4 + 216)) === 0))) === 0))) { goto B472; }
goto B49;
B473:
$l2 = (F1238::run($l17));
if (((($l2 >= 0x80000000 ? $l2 - 0x100000000 : $l2) > namespace\__s32(4294967295)))) { goto B471; }
$l5 = 24;
$l2 = 1053832;
if ((((namespace\__loadI64($l4 + 216)) === 0))) { goto B49; }
B472:
namespace\f85((namespace\__loadI6432U($l4 + 200)));
goto B49;
B471:
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
$l12 = $l2 | (($l12 << (6 & 31)) & 0xFFFFFFFF);
$l2 = ($l15 + 6) & 0xFFFFFFFF;
if ((($l2 < 8))) { continue 1; }
$l2 = ($l15 + 4294967294) & 0xFFFFFFFF;
namespace\f99(($l4 + 200) & 0xFFFFFFFF, $l12 >> ($l2 & 31));
continue 1;
}
B363:
namespace\f48(1922764697, 76);
namespace\__trap();
B362:
namespace\f48(1922764697, 67);
namespace\__trap();
B361:
namespace\f48(1922764697, 58);
namespace\__trap();
B360:
namespace\f48(1922764697, 51);
namespace\__trap();
B350:
$l7 = (F1238::run($l2));
namespace\__storeI32((namespace\f74(($l4 + 664) & 0xFFFFFFFF, 4, 3845529395)), ((($l7 >= 0x80000000 ? $l7 - 0x100000000 : $l7) < namespace\__s32(0))) ? 64 : $l7);
$l2 = ($l2 + 1) & 0xFFFFFFFF;
continue 1;
}
B51:
namespace\f64(($l4 + 640) & 0xFFFFFFFF);
B50:
$t124 = (namespace\f63(1220216, ($l4 + 544) & 0xFFFFFFFF));
if ($t124 === 0) { goto B548; } elseif ($t124 === 1) { goto B547; } elseif ($t124 === 2) { goto B547; } elseif ($t124 === 3) { goto B546; } elseif ($t124 === 4) { goto B546; } elseif ($t124 === 5) { goto B545; } elseif ($t124 === 6) { goto B543; } elseif ($t124 === 7) { goto B541; } elseif ($t124 === 8) { goto B542; } elseif ($t124 === 9) { goto B540; } elseif ($t124 === 10) { goto B539; } elseif ($t124 === 11) { goto B538; } elseif ($t124 === 12) { goto B537; } elseif ($t124 === 13) { goto B536; } elseif ($t124 === 14) { goto B535; } else { goto B534; }
B548:
$l2 = (($l5 === 0)) ? 1299072 : $l7;
F1239::run(($l4 + 200) & 0xFFFFFFFF, $l1, $l2, $l5, $l3);
if (((namespace\__loadI328U($l4 + 200)))) { goto B544; }
namespace\__copy($__bloodpdfEngineM, ($l4 + 376) & 0xFFFFFFFF, ($l4 + 208) & 0xFFFFFFFF, 96);
goto B529;
B547:
$l2 = (($l5 === 0)) ? 1299072 : $l7;
F1240::run(($l4 + 200) & 0xFFFFFFFF, $l1, $l2, $l5);
if (((namespace\__loadI328U($l4 + 200)))) { goto B544; }
namespace\__copy($__bloodpdfEngineM, ($l4 + 376) & 0xFFFFFFFF, ($l4 + 208) & 0xFFFFFFFF, 96);
goto B529;
B546:
$l2 = (($l5 === 0)) ? 1299072 : $l7;
F1241::run(($l4 + 200) & 0xFFFFFFFF, $l1, $l2, $l5);
if (((namespace\__loadI328U($l4 + 200)))) { goto B544; }
namespace\__copy($__bloodpdfEngineM, ($l4 + 376) & 0xFFFFFFFF, ($l4 + 208) & 0xFFFFFFFF, 96);
goto B529;
B545:
$l2 = (($l5 === 0)) ? 1299072 : $l7;
F1242::run(($l4 + 200) & 0xFFFFFFFF, $l1, $l2, $l5);
if (((namespace\__loadI328U($l4 + 200)))) { goto B544; }
namespace\__copy($__bloodpdfEngineM, ($l4 + 376) & 0xFFFFFFFF, ($l4 + 208) & 0xFFFFFFFF, 96);
goto B529;
B544:
$l8 = (namespace\__loadI64($l4 + 216));
$l17 = (namespace\__loadI32($l4 + 212));
$l16 = (namespace\__loadI32($l4 + 208));
$l9 = (namespace\__loadI64($l4 + 224));
namespace\__storeI64($l4 + 488, $l9);
namespace\__storeI64($l4 + 480, $l8);
namespace\__storeI32($l4 + 476, $l17);
namespace\__storeI32($l4 + 472, $l16);
if (((((F1243::run($l2, $l5)) & 1) === 0))) { goto B598; }
if ((($l9 < 1))) { goto B602; }
namespace\f64(($l4 + 472) & 0xFFFFFFFF);
B602:
F1244::run(($l4 + 200) & 0xFFFFFFFF, $l1, $l2, $l5, $l3);
$l2 = ($l4 + 208) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l4 + 200)))) { goto B597; }
namespace\__copy($__bloodpdfEngineM, ($l4 + 376) & 0xFFFFFFFF, $l2, 96);
goto B529;
B598:
if ((($l6 === 0))) { goto B615; }
namespace\f85($l7);
B615:
if ((((namespace\__loadI64($l4 + 560)) < 1))) { goto B620; }
namespace\f64(($l4 + 544) & 0xFFFFFFFF);
B620:
namespace\__storeI64($l11 + 16, (namespace\__loadI64($l4 + 488)));
namespace\__storeI64($l11 + 8, (namespace\__loadI64($l4 + 480)));
namespace\__storeI64($l11, (namespace\__loadI64($l4 + 472)));
goto B32;
B597:
namespace\__storeI64($l11 + 16, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l11 + 8, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l11, (namespace\__loadI64($l2)));
if ((($l6 === 0))) { goto B640; }
namespace\f85($l7);
B640:
$l2 = 1;
if ((((namespace\__loadI64($l4 + 560)) < 1))) { goto B31; }
namespace\f64(($l4 + 544) & 0xFFFFFFFF);
goto B31;
B543:
if ((((namespace\__loadI64($l4 + 560)) < 1))) { goto B530; }
goto B531;
B542:
if ((((namespace\__loadI64($l4 + 560)) < 1))) { goto B532; }
goto B533;
B541:
if ((((namespace\__loadI64($l4 + 560)) >= 1))) { goto B531; }
goto B530;
B540:
if ((((namespace\__loadI64($l4 + 560)) >= 1))) { goto B533; }
goto B532;
B539:
if ((((namespace\__loadI64($l4 + 560)) >= 1))) { goto B533; }
goto B532;
B538:
if ((((namespace\__loadI64($l4 + 560)) >= 1))) { goto B533; }
goto B532;
B537:
if ((((namespace\__loadI64($l4 + 560)) >= 1))) { goto B533; }
goto B532;
B536:
if ((((namespace\__loadI64($l4 + 560)) >= 1))) { goto B533; }
goto B532;
B535:
if ((((namespace\__loadI64($l4 + 560)) >= 1))) { goto B533; }
goto B532;
B534:
$l17 = (($l5 === 0)) ? 1299072 : $l7;
if (((((F1243::run($l17, $l5)) & 1) === 0))) { goto B697; }
if ((((namespace\__loadI64($l4 + 560)) < 1))) { goto B702; }
namespace\f64(($l4 + 544) & 0xFFFFFFFF);
B702:
F1244::run(($l4 + 200) & 0xFFFFFFFF, $l1, $l17, $l5, $l3);
$l2 = ($l4 + 208) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l4 + 200)))) { goto B710; }
namespace\__copy($__bloodpdfEngineM, $l10, $l2, 96);
if ((($l6 === 0))) { goto B715; }
namespace\f85($l7);
B715:
$l2 = 0;
namespace\__storeI328($l11, 0);
goto B31;
B710:
namespace\__storeI64($l11 + 16, (namespace\__loadI64($l2 + 16)));
namespace\__storeI64($l11 + 8, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l11, (namespace\__loadI64($l2)));
$l2 = 1;
if ((($l6 === 0))) { goto B31; }
namespace\f85($l7);
goto B31;
B697:
namespace\__storeI328($l0 + 8, 3);
namespace\__storeI64($l10, (namespace\__loadI64($l4 + 544)));
namespace\__storeI64($l10 + 8, (namespace\__loadI64($l4 + 552)));
namespace\__storeI64($l10 + 16, (namespace\__loadI64($l4 + 560)));
namespace\__storeI64($l0 + 56, $l6);
namespace\__storeI64($l0 + 48, $l5);
namespace\__storeI32($l0 + 44, $l2);
namespace\__storeI32($l0 + 40, $l7);
$l2 = 0;
goto B31;
B533:
namespace\f64(($l4 + 544) & 0xFFFFFFFF);
B532:
namespace\__storeI64($l0 + 32, $l6);
namespace\__storeI64($l0 + 24, $l5);
namespace\__storeI32($l0 + 20, $l2);
namespace\__storeI32($l0 + 16, $l7);
namespace\__storeI328($l0 + 8, 2);
$l2 = 0;
goto B31;
B531:
namespace\f64(($l4 + 544) & 0xFFFFFFFF);
B530:
F698::run(($l4 + 8) & 0xFFFFFFFF, (($l5 === 0)) ? 1299072 : $l7, $l5);
$l2 = (namespace\__loadI32($l4 + 8));
$l17 = (namespace\__loadI32($l4 + 12));
$l5 = (namespace\__loadI64($l4 + 16));
namespace\__storeI64($l0 + 32, (namespace\__loadI64($l4 + 24)));
namespace\__storeI64($l0 + 24, $l5);
namespace\__storeI32($l0 + 20, $l17);
namespace\__storeI32($l0 + 16, $l2);
if ((($l6 === 0))) { goto B774; }
namespace\f85($l7);
B774:
namespace\__storeI328($l11, 1);
$l2 = 0;
goto B31;
B529:
if ((($l6 === 0))) { goto B783; }
namespace\f85($l7);
B783:
if ((((namespace\__loadI64($l4 + 560)) < 1))) { goto B788; }
namespace\f64(($l4 + 544) & 0xFFFFFFFF);
B788:
$l2 = 0;
namespace\__storeI328($l11, 0);
namespace\__copy($__bloodpdfEngineM, $l10, ($l4 + 376) & 0xFFFFFFFF, 96);
goto B31;
B49:
namespace\__store24($l0 + 8, 0, $l5, $l2);
if ((((namespace\__loadI64($l4 + 560)) < 1))) { goto B803; }
namespace\f64(($l4 + 544) & 0xFFFFFFFF);
B803:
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
