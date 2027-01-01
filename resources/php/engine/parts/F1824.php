<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1824 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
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
$l12 = ($__bloodpdfEngineG0 - 864) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
$l13 = 0;
if ((($l11 > 31))) { goto B29; }
if (((namespace\__loadI328U($l10 + 12)) & 1)) { goto B29; }
if (((F1393::run($l1)) & 1)) { goto B35; }
$l11 = ($l0 + 8) & 0xFFFFFFFF;
namespace\__storeI64($l11 + 16, (namespace\__loadI64($l1 + 16)));
namespace\__storeI64($l11 + 8, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l11, (namespace\__loadI64($l1)));
$l13 = 1;
$l14 = (namespace\__loadI64($l0 + 24));
if ((($l14 > 0))) { goto B47; }
if ((($l14 !== -5764607523034234880))) { goto B29; }
B47:
namespace\f73($l11);
goto B29;
B35:
$l15 = ((($l12 + 328) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l14 = (namespace\__loadI64($l1 + 16));
$t12 = namespace\__loadI64($l1 + 8);
$l13 = (int)(($l14 < -6917529027641081856));
$l16 = ($l13) ? (((($l14 >> 56) & 255)) & 31) : $t12;
namespace\f97(($l12 + 840) & 0xFFFFFFFF, $l16);
$l17 = ($l11 + 1) & 0xFFFFFFFF;
$t13 = namespace\__loadI32($l1);
$l18 = ($l13) ? $l1 : $t13;
$l19 = ($l18 + 4294967295) & 0xFFFFFFFF;
$l20 = ((($l12 + 456) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l21 = ((($l12 + 736) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l22 = ((($l12 + 680) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l23 = ((($l12 + 568) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l24 = ((($l12 + 624) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l25 = (namespace\__loadI64($l8 + 8));
$l26 = (namespace\__loadI32($l8));
$l27 = 0;
$l28 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l13 = ($l28 & 0xFFFFFFFF);
$l29 = $l27 & 255;
$l14 = $l28;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l14 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B106; }
$l30 = ($l18 + $l13) & 0xFFFFFFFF;
$l11 = (namespace\__loadI328U($l30));
if ((($l29 === 0))) { goto B107; }
$l31 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
if ((($l11 !== 92))) { goto B118; }
if ((!(($l31 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B118; }
namespace\f99(($l12 + 840) & 0xFFFFFFFF, 92);
$t21 = namespace\__loadI328U((($l30 + 1) & 0xFFFFFFFF));
namespace\f99(($l12 + 840) & 0xFFFFFFFF, $t21);
$l13 = ($l13 + 2) & 0xFFFFFFFF;
$l14 = (\is_int($v64 = $l14 + 2) ? $v64 : namespace\__add64($l14, 2));
continue 1;
B118:
break;
}
namespace\f99(($l12 + 840) & 0xFFFFFFFF, $l11);
$l27 = (($l11 === $l29)) ? 0 : $l27;
$l28 = $l31;
continue 1;
B107:
if ((($l11 === 34))) { goto B105; }
if ((($l11 === 39))) { goto B105; }
if ((($l28 === 0))) { goto B142; }
$l13 = (namespace\__loadI328U((($l19 + $l13) & 0xFFFFFFFF)));
if (((F1825::run($l13)) & 1)) { goto B141; }
if ((($l13 === 45))) { goto B141; }
if ((($l13 === 95))) { goto B141; }
B142:
$l32 = (\is_int($v64 = $l28 + 4) ? $v64 : namespace\__add64($l28, 4));
if (((($l16 ^ \PHP_INT_MIN) < ($l32 ^ \PHP_INT_MIN)))) { goto B141; }
namespace\f67(($l12 + 176) & 0xFFFFFFFF, $l1, $l28, $l32);
$l14 = (namespace\__loadI64($l12 + 192));
namespace\__storeI64($l12 + 448, $l14);
namespace\__storeI64($l12 + 440, (namespace\__loadI64($l12 + 184)));
namespace\__storeI64($l12 + 432, (namespace\__loadI64($l12 + 176)));
$l13 = (F300::run(($l12 + 432) & 0xFFFFFFFF, 1225064));
if ((($l14 < 1))) { goto B168; }
namespace\f64(($l12 + 432) & 0xFFFFFFFF);
B168:
if (((($l13 & 1) === 0))) { goto B141; }
$l27 = 1;
$l11 = 0;
$l33 = $l32;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l29 = $l11;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l13 = ($l18 + (($l33 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l14 = $l33;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l14 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B182; }
if (((($l27 >= 0x80000000 ? $l27 - 0x100000000 : $l27) < namespace\__s32(1)))) { goto B182; }
$l11 = (namespace\__loadI328U($l13));
$l34 = $l29 & 255;
if ((($l34 === 0))) { goto B187; }
$l31 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
if ((($l11 !== 92))) { goto B200; }
if ((!(($l31 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B200; }
$l13 = ($l13 + 2) & 0xFFFFFFFF;
$l14 = (\is_int($v64 = $l14 + 2) ? $v64 : namespace\__add64($l14, 2));
continue 1;
B200:
break;
}
$l29 = (($l11 === $l34)) ? 0 : $l29;
$l33 = $l31;
continue 1;
B187:
break;
}
$t43 = ($l11 + 4294967262) & 0xFFFFFFFF;
if ($t43 === 0) { goto B217; } elseif ($t43 === 1) { goto B218; } elseif ($t43 === 2) { goto B218; } elseif ($t43 === 3) { goto B218; } elseif ($t43 === 4) { goto B218; } elseif ($t43 === 5) { goto B217; } elseif ($t43 === 6) { goto B220; } elseif ($t43 === 7) { goto B219; } else { goto B218; }
B220:
$l13 = ($l27 + 1) & 0xFFFFFFFF;
if (((($l13 >= 0x80000000 ? $l13 - 0x100000000 : $l13) < ($l27 >= 0x80000000 ? $l27 - 0x100000000 : $l27)))) { goto B104; }
$l11 = 0;
$l27 = $l13;
goto B217;
B219:
$l11 = 0;
$l27 = ($l27 + 4294967295) & 0xFFFFFFFF;
if (($l27)) { goto B217; }
$l14 = $l33;
goto B178;
B218:
$l11 = 0;
B217:
$l33 = (\is_int($v64 = $l33 + 1) ? $v64 : namespace\__add64($l33, 1));
continue 1;
B182:
break;
}
if (($l27)) { goto B141; }
B178:
namespace\f67(($l12 + 152) & 0xFFFFFFFF, $l1, $l32, $l14);
$l31 = (namespace\__loadI64($l12 + 168));
namespace\__storeI64($l12 + 832, $l31);
$l28 = (namespace\__loadI64($l12 + 160));
namespace\__storeI64($l12 + 824, $l28);
namespace\__storeI32($l12 + 820, (namespace\__loadI32($l12 + 156)));
$l13 = (namespace\__loadI32($l12 + 152));
namespace\__storeI32($l12 + 816, $l13);
$l11 = (int)(($l31 < -6917529027641081856));
$l28 = ($l11) ? (((($l31 >> 56) & 255)) & 31) : $l28;
$l34 = ($l11) ? (($l12 + 816) & 0xFFFFFFFF) : $l13;
$l32 = 0;
$l11 = 0;
$l35 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l30 = $l11;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l13 = ($l34 + (($l32 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l31 = $l32;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l29 = (int)(!(($l31 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN)));
if (($l29)) { goto B267; }
$l11 = (namespace\__loadI328U($l13));
$l27 = $l30 & 255;
if ((($l27 === 0))) { goto B275; }
$l33 = (\is_int($v64 = $l31 + 1) ? $v64 : namespace\__add64($l31, 1));
if ((($l11 !== 92))) { goto B287; }
$l13 = ($l13 + 2) & 0xFFFFFFFF;
$l31 = (\is_int($v64 = $l31 + 2) ? $v64 : namespace\__add64($l31, 2));
if (((($l33 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN)))) { continue 1; }
B287:
break;
}
$l30 = (($l11 === $l27)) ? 0 : $l30;
$l32 = $l33;
continue 1;
B275:
break;
}
$t56 = ($l11 + 4294967262) & 0xFFFFFFFF;
if ($t56 === 0) { goto B304; } elseif ($t56 === 1) { goto B305; } elseif ($t56 === 2) { goto B305; } elseif ($t56 === 3) { goto B305; } elseif ($t56 === 4) { goto B305; } elseif ($t56 === 5) { goto B304; } elseif ($t56 === 6) { goto B307; } elseif ($t56 === 7) { goto B306; } else { goto B305; }
B307:
$l13 = ($l35 + 1) & 0xFFFFFFFF;
if (((($l13 >= 0x80000000 ? $l13 - 0x100000000 : $l13) < ($l35 >= 0x80000000 ? $l35 - 0x100000000 : $l35)))) { goto B103; }
$l11 = 0;
$l35 = $l13;
goto B304;
B306:
$l11 = 0;
$l35 = ($l35 - ((int)((($l35 >= 0x80000000 ? $l35 - 0x100000000 : $l35) > namespace\__s32(0))))) & 0xFFFFFFFF;
goto B304;
B305:
$l13 = (int)(($l11 !== 44));
$l11 = 0;
if (($l13)) { goto B304; }
if ((($l35 === 0))) { goto B303; }
B304:
$l32 = (\is_int($v64 = $l32 + 1) ? $v64 : namespace\__add64($l32, 1));
continue 1;
B303:
break;
}
namespace\f67(($l12 + 104) & 0xFFFFFFFF, ($l12 + 816) & 0xFFFFFFFF, 0, $l32);
namespace\__storeI64($l12 + 424, (namespace\__loadI64($l12 + 120)));
namespace\__storeI64($l12 + 416, (namespace\__loadI64($l12 + 112)));
namespace\__storeI64($l12 + 408, (namespace\__loadI64($l12 + 104)));
namespace\f65(($l12 + 80) & 0xFFFFFFFF, ($l12 + 408) & 0xFFFFFFFF);
$l33 = (namespace\__loadI64($l12 + 96));
$l36 = (namespace\__loadI64($l12 + 88));
$l13 = (namespace\__loadI32($l12 + 84));
$l11 = (namespace\__loadI32($l12 + 80));
if ((((namespace\__loadI64($l12 + 424)) < 1))) { goto B266; }
namespace\f64(($l12 + 408) & 0xFFFFFFFF);
goto B266;
B267:
namespace\f65(($l12 + 128) & 0xFFFFFFFF, ($l12 + 816) & 0xFFFFFFFF);
$l32 = 0;
$l33 = (namespace\__loadI64($l12 + 144));
$l36 = (namespace\__loadI64($l12 + 136));
$l13 = (namespace\__loadI32($l12 + 132));
$l11 = (namespace\__loadI32($l12 + 128));
B266:
namespace\__storeI32($l12 + 792, $l11);
namespace\__storeI32($l12 + 796, $l13);
namespace\__storeI64($l12 + 800, $l36);
namespace\__storeI64($l12 + 808, $l33);
if ((!(($l31 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN)))) { goto B373; }
$l31 = (namespace\__loadI64($l12 + 832));
$t75 = namespace\__loadI64($l12 + 824);
namespace\f67(($l12 + 56) & 0xFFFFFFFF, ($l12 + 816) & 0xFFFFFFFF, (\is_int($v64 = $l32 + 1) ? $v64 : namespace\__add64($l32, 1)), (($l31 < -6917529027641081856)) ? (((($l31 >> 56) & 255)) & 31) : $t75);
$l31 = (namespace\__loadI64($l12 + 72));
$l28 = (namespace\__loadI64($l12 + 64));
$l13 = (namespace\__loadI32($l12 + 60));
$l11 = (namespace\__loadI32($l12 + 56));
if ((((namespace\__loadI64($l12 + 832)) < 1))) { goto B388; }
namespace\f64(($l12 + 816) & 0xFFFFFFFF);
B388:
namespace\__storeI64($l12 + 400, $l31);
namespace\__storeI64($l12 + 392, $l28);
namespace\__storeI32($l12 + 388, $l13);
namespace\__storeI32($l12 + 384, $l11);
namespace\f65(($l12 + 32) & 0xFFFFFFFF, ($l12 + 384) & 0xFFFFFFFF);
$l31 = (namespace\__loadI64($l12 + 48));
$l28 = (namespace\__loadI64($l12 + 40));
$l13 = (namespace\__loadI32($l12 + 36));
$l11 = (namespace\__loadI32($l12 + 32));
if ((((namespace\__loadI64($l12 + 400)) < 1))) { goto B371; }
$l30 = ($l12 + 384) & 0xFFFFFFFF;
goto B372;
B373:
$l28 = 0;
$l13 = 0;
$l11 = 1097744;
if ((((namespace\__loadI64($l12 + 832)) >= 1))) { goto B416; }
$l31 = 0;
goto B371;
B416:
$l30 = ($l12 + 816) & 0xFFFFFFFF;
$l31 = 0;
B372:
namespace\f64($l30);
B371:
namespace\__storeI64($l12 + 784, $l31);
namespace\__storeI64($l12 + 776, $l28);
namespace\__storeI32($l12 + 772, $l13);
namespace\__storeI32($l12 + 768, $l11);
$l13 = (namespace\__loadI32($l10 + 8));
if ((($l13 < 1024))) { goto B432; }
if ((($l31 < 1))) { goto B437; }
namespace\f64(($l12 + 768) & 0xFFFFFFFF);
B437:
if ((($l33 < 1))) { goto B442; }
namespace\f64(($l12 + 792) & 0xFFFFFFFF);
B442:
if ((((namespace\__loadI64($l12 + 856)) === 0))) { goto B447; }
namespace\f85((namespace\__loadI6432U($l12 + 840)));
B447:
namespace\__storeI328($l10 + 12, 1);
$l13 = 0;
goto B29;
B432:
namespace\__storeI32($l10 + 8, ($l13 + 1) & 0xFFFFFFFF);
namespace\__storeI64($l12 + 360, (namespace\__loadI64($l12 + 792)));
namespace\__storeI64($l12 + 368, (namespace\__loadI64($l12 + 800)));
$l31 = (namespace\__loadI64($l12 + 808));
namespace\__storeI64($l12 + 376, $l31);
if ((($l31 > 0))) { goto B467; }
if ((($l31 !== -5764607523034234880))) { goto B466; }
B467:
namespace\f73(($l12 + 360) & 0xFFFFFFFF);
$l31 = (namespace\__loadI64($l12 + 376));
B466:
$l13 = (F1605::run($l26, $l25, ($l12 + 360) & 0xFFFFFFFF));
if ((($l31 < 1))) { goto B479; }
namespace\f64(($l12 + 360) & 0xFFFFFFFF);
B479:
if (((($l13 & 1) === 0))) { goto B484; }
if ((((namespace\__loadI64($l12 + 784)) < 1))) { goto B487; }
namespace\f64(($l12 + 768) & 0xFFFFFFFF);
B487:
if ((((namespace\__loadI64($l12 + 856)) === 0))) { goto B493; }
namespace\f85((namespace\__loadI6432U($l12 + 840)));
B493:
namespace\__storeI64($l15 + 16, (namespace\__loadI64($l12 + 808)));
namespace\__storeI64($l15 + 8, (namespace\__loadI64($l12 + 800)));
namespace\__storeI64($l15, (namespace\__loadI64($l12 + 792)));
$l14 = (namespace\__loadI64($l12 + 352));
if ((($l14 > 0))) { goto B507; }
if ((($l14 !== -5764607523034234880))) { goto B506; }
B507:
namespace\f73($l15);
B506:
if ((($l33 < 1))) { goto B517; }
namespace\f64(($l12 + 792) & 0xFFFFFFFF);
B517:
namespace\__storeI328($l12 + 328, 1);
if ((((namespace\__loadI328U($l9)) !== 1))) { goto B523; }
F1026::run($l9);
B523:
namespace\__storeI64($l9 + 24, (namespace\__loadI64($l12 + 352)));
namespace\__storeI64($l9 + 16, (namespace\__loadI64($l12 + 344)));
namespace\__storeI64($l9 + 8, (namespace\__loadI64($l12 + 336)));
namespace\__storeI64($l9, (namespace\__loadI64($l12 + 328)));
$l13 = 0;
goto B29;
B484:
if ((($l6 !== 4294967295))) { goto B541; }
F1820::run(($l12 + 680) & 0xFFFFFFFF, $l2, $l3, ($l12 + 792) & 0xFFFFFFFF);
goto B540;
B541:
F1821::run(($l12 + 680) & 0xFFFFFFFF, $l4, $l5, $l6, $l7, ($l12 + 792) & 0xFFFFFFFF);
B540:
namespace\__storeI328($l12 + 736, 0);
if ((((namespace\__loadI328U($l12 + 680)) === 0))) { goto B550; }
namespace\__storeI64($l12 + 728, (namespace\__loadI64($l22 + 16)));
namespace\__storeI64($l12 + 720, (namespace\__loadI64($l22 + 8)));
namespace\__storeI64($l12 + 712, (namespace\__loadI64($l22)));
namespace\__storeI64($l12 + 304, (namespace\__loadI64($l8)));
namespace\__storeI64($l12 + 312, (namespace\__loadI64($l8 + 8)));
namespace\__storeI64($l12 + 320, (namespace\__loadI64($l8 + 16)));
F994::run(($l12 + 304) & 0xFFFFFFFF);
namespace\__storeI64($l12 + 672, (namespace\__loadI64($l12 + 320)));
namespace\__storeI64($l12 + 664, (namespace\__loadI64($l12 + 312)));
namespace\__storeI64($l12 + 656, (namespace\__loadI64($l12 + 304)));
$l31 = (namespace\__loadI64($l12 + 808));
namespace\__storeI64($l12 + 296, $l31);
namespace\__storeI64($l12 + 280, (namespace\__loadI64($l12 + 792)));
namespace\__storeI64($l12 + 288, (namespace\__loadI64($l12 + 800)));
if ((($l31 > 0))) { goto B102; }
if ((($l31 === -5764607523034234880))) { goto B102; }
goto B101;
B550:
if ((($l33 < 1))) { goto B100; }
namespace\f64(($l12 + 792) & 0xFFFFFFFF);
goto B100;
B141:
$l14 = (namespace\__loadI64($l10));
if (((($l14 ^ \PHP_INT_MIN) < (65536 ^ \PHP_INT_MIN)))) { goto B591; }
if ((((namespace\__loadI64($l12 + 856)) === 0))) { goto B596; }
namespace\f85((namespace\__loadI6432U($l12 + 840)));
B596:
namespace\__storeI328($l10 + 12, 1);
$l13 = 0;
goto B29;
B591:
namespace\__storeI64($l10, (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1)));
$t147 = namespace\__loadI328U($l30);
namespace\f99(($l12 + 840) & 0xFFFFFFFF, $t147);
$l28 = (\is_int($v64 = $l28 + 1) ? $v64 : namespace\__add64($l28, 1));
goto B85;
B106:
$l30 = (namespace\__loadI32($l12 + 840));
$l14 = (namespace\__loadI64($l12 + 848));
F698::run(($l12 + 200) & 0xFFFFFFFF, (($l14 === 0)) ? 1299072 : $l30, $l14);
$l13 = (namespace\__loadI32($l12 + 200));
$l11 = (namespace\__loadI32($l12 + 204));
$l14 = (namespace\__loadI64($l12 + 208));
namespace\__storeI64($l0 + 24, (namespace\__loadI64($l12 + 216)));
namespace\__storeI64($l0 + 16, $l14);
namespace\__storeI32($l0 + 12, $l11);
namespace\__storeI32($l0 + 8, $l13);
$l13 = 1;
if ((((namespace\__loadI64($l12 + 856)) === 0))) { goto B29; }
namespace\f85($l30);
goto B29;
B105:
namespace\f99(($l12 + 840) & 0xFFFFFFFF, $l11);
$l28 = (\is_int($v64 = $l28 + 1) ? $v64 : namespace\__add64($l28, 1));
$l27 = $l11;
continue 1;
B104:
namespace\f45(1745679537, 240);
namespace\__trap();
B103:
namespace\f45(1745679537, 354);
namespace\__trap();
B102:
namespace\f73(($l12 + 280) & 0xFFFFFFFF);
B101:
$l13 = (namespace\f74(($l12 + 656) & 0xFFFFFFFF, 24, 3491359075));
namespace\__storeI64($l13 + 16, (namespace\__loadI64($l12 + 296)));
namespace\__storeI64($l13 + 8, (namespace\__loadI64($l12 + 288)));
namespace\__storeI64($l13, (namespace\__loadI64($l12 + 280)));
F1824::run(($l12 + 248) & 0xFFFFFFFF, ($l12 + 712) & 0xFFFFFFFF, $l2, $l3, $l4, $l5, $l6, $l7, ($l12 + 656) & 0xFFFFFFFF, ($l12 + 736) & 0xFFFFFFFF, $l10, $l17);
$t160 = namespace\__loadI32($l12 + 656);
$t161 = namespace\__loadI64($l12 + 664);
$t162 = namespace\__loadI64($l12 + 672);
namespace\f346($t160, $t161, $t162);
namespace\__storeI64($l12 + 648, (namespace\__loadI64($l12 + 272)));
namespace\__storeI64($l12 + 640, (namespace\__loadI64($l12 + 264)));
namespace\__storeI64($l12 + 632, (namespace\__loadI64($l12 + 256)));
namespace\__storeI64($l12 + 624, (namespace\__loadI64($l12 + 248)));
if ((($l6 === 4294967295))) { goto B98; }
$l13 = (F1393::run(($l12 + 712) & 0xFFFFFFFF));
if ((((namespace\__loadI64($l12 + 728)) < 1))) { goto B674; }
namespace\f64(($l12 + 712) & 0xFFFFFFFF);
B674:
if (((($l13 & 1) === 0))) { goto B99; }
if ((((namespace\__loadI328U($l12 + 624)) === 0))) { goto B96; }
F1826::run(($l12 + 8) & 0xFFFFFFFF, $l4, $l5, $l6, $l7, ($l12 + 792) & 0xFFFFFFFF, $l24);
$l31 = (namespace\__loadI64($l12 + 24));
$l28 = (namespace\__loadI64($l12 + 16));
$l11 = (namespace\__loadI32($l12 + 12));
$l13 = (namespace\__loadI32($l12 + 8));
if ((((namespace\__loadI328U($l12 + 624)) !== 1))) { goto B694; }
F1026::run(($l12 + 624) & 0xFFFFFFFF);
B694:
if ((($l33 < 1))) { goto B700; }
namespace\f64(($l12 + 792) & 0xFFFFFFFF);
B700:
namespace\__storeI32($l12 + 604, $l11);
namespace\__storeI32($l12 + 600, $l13);
namespace\__storeI64($l12 + 616, $l31);
namespace\__storeI64($l12 + 608, $l28);
$l11 = (int)(($l31 < -6917529027641081856));
if ((((($l11) ? (((($l31 >> 56) & 255)) & 31) : $l28) !== 19))) { goto B97; }
if (((namespace\f21(($l11) ? (($l12 + 600) & 0xFFFFFFFF) : $l13, 1060714, 19)))) { goto B97; }
if ((($l31 < 1))) { goto B100; }
namespace\f64(($l12 + 600) & 0xFFFFFFFF);
B100:
$l11 = 0;
namespace\__storeI328($l12 + 568, 0);
goto B93;
B99:
if ((($l33 < 1))) { goto B94; }
goto B95;
B98:
if ((((namespace\__loadI64($l12 + 728)) < 1))) { goto B727; }
namespace\f64(($l12 + 712) & 0xFFFFFFFF);
B727:
if ((($l33 >= 1))) { goto B95; }
goto B94;
B97:
namespace\__storeI64($l23, (namespace\__loadI64($l12 + 600)));
namespace\__storeI64($l23 + 8, (namespace\__loadI64($l12 + 608)));
namespace\__storeI64($l23 + 16, (namespace\__loadI64($l12 + 616)));
namespace\__storeI328($l12 + 568, 1);
if (((namespace\__loadI328U($l10 + 12)))) { goto B92; }
$l13 = (namespace\__loadI328U($l12 + 736));
goto B89;
B96:
if ((($l33 < 1))) { goto B94; }
B95:
namespace\f64(($l12 + 792) & 0xFFFFFFFF);
B94:
namespace\__storeI64($l12 + 592, (namespace\__loadI64($l12 + 648)));
namespace\__storeI64($l12 + 584, (namespace\__loadI64($l12 + 640)));
namespace\__storeI64($l12 + 576, (namespace\__loadI64($l12 + 632)));
$l31 = (namespace\__loadI64($l12 + 624));
namespace\__storeI64($l12 + 568, $l31);
$l11 = ($l31 & 0xFFFFFFFF);
B93:
if ((((namespace\__loadI328U($l10 + 12)) === 0))) { goto B90; }
if (((($l11 & 255) !== 1))) { goto B91; }
B92:
F1026::run(($l12 + 568) & 0xFFFFFFFF);
B91:
if ((((namespace\__loadI328U($l12 + 736)) !== 1))) { goto B775; }
F1026::run(($l12 + 736) & 0xFFFFFFFF);
B775:
if ((((namespace\__loadI64($l12 + 784)) < 1))) { goto B781; }
namespace\f64(($l12 + 768) & 0xFFFFFFFF);
B781:
$l13 = 0;
if ((((namespace\__loadI64($l12 + 856)) === 0))) { goto B29; }
namespace\f85((namespace\__loadI6432U($l12 + 840)));
goto B29;
B90:
$l13 = (namespace\__loadI328U($l12 + 736));
if (((($l11 & 255) === 0))) { goto B88; }
B89:
if (((($l13 & 255) !== 1))) { goto B800; }
F1026::run(($l12 + 736) & 0xFFFFFFFF);
B800:
if ((((namespace\__loadI64($l12 + 784)) < 1))) { goto B805; }
namespace\f64(($l12 + 768) & 0xFFFFFFFF);
B805:
$l28 = (namespace\__loadI64($l23 + 16));
namespace\__storeI64($l12 + 560, $l28);
$l31 = (namespace\__loadI64($l23 + 8));
namespace\__storeI64($l12 + 552, $l31);
namespace\__storeI64($l12 + 544, (namespace\__loadI64($l23)));
$l13 = (int)(($l28 < -6917529027641081856));
$l31 = ($l13) ? (((($l28 >> 56) & 255)) & 31) : $l31;
if ((((65536 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN)))) { goto B820; }
$l33 = (namespace\__loadI64($l10));
if ((!namespace\__ltu64(((\is_int($v64 = 65536 - $l31) ? $v64 : namespace\__sub64(65536, $l31))), $l33))) { goto B819; }
B820:
if ((($l28 < 1))) { goto B830; }
namespace\f64(($l12 + 544) & 0xFFFFFFFF);
B830:
if ((((namespace\__loadI64($l12 + 856)) === 0))) { goto B835; }
namespace\f85((namespace\__loadI6432U($l12 + 840)));
B835:
namespace\__storeI328($l10 + 12, 1);
$l13 = 0;
goto B29;
B819:
namespace\__storeI64($l10, (\is_int($v64 = $l33 + $l31) ? $v64 : namespace\__add64($l33, $l31)));
$t225 = namespace\__loadI32($l12 + 544);
namespace\f98(($l12 + 840) & 0xFFFFFFFF, ($l13) ? (($l12 + 544) & 0xFFFFFFFF) : $t225, $l31);
if ((((namespace\__loadI64($l12 + 560)) < 1))) { goto B86; }
$l13 = ($l12 + 544) & 0xFFFFFFFF;
goto B87;
B88:
if (((($l13 & 255) === 0))) { goto B855; }
namespace\__storeI64($l12 + 224, (namespace\__loadI64($l21)));
namespace\__storeI64($l12 + 232, (namespace\__loadI64($l21 + 8)));
$l31 = (namespace\__loadI64($l21 + 16));
namespace\__storeI64($l12 + 240, $l31);
$l28 = (namespace\__loadI64($l12 + 760));
if ((($l31 > 0))) { goto B868; }
if ((($l31 !== -5764607523034234880))) { goto B867; }
B868:
namespace\f73(($l12 + 224) & 0xFFFFFFFF);
$l31 = (namespace\__loadI64($l12 + 240));
B867:
$l13 = (F1605::run($l26, $l25, ($l12 + 224) & 0xFFFFFFFF));
if ((($l31 < 1))) { goto B880; }
namespace\f64(($l12 + 224) & 0xFFFFFFFF);
B880:
if (((($l13 & 1) === 0))) { goto B885; }
if ((((namespace\__loadI64($l12 + 784)) < 1))) { goto B888; }
namespace\f64(($l12 + 768) & 0xFFFFFFFF);
B888:
if ((((namespace\__loadI64($l12 + 856)) === 0))) { goto B894; }
namespace\f85((namespace\__loadI6432U($l12 + 840)));
B894:
namespace\__storeI64($l12 + 271, (namespace\__loadI64($l21 + 16)));
namespace\__storeI64($l12 + 263, (namespace\__loadI64($l21 + 8)));
namespace\__storeI64($l12 + 255, (namespace\__loadI64($l21)));
if ((((namespace\__loadI328U($l9)) !== 1))) { goto B907; }
F1026::run($l9);
B907:
namespace\__storeI328($l9, 1);
namespace\__storeI64($l9 + 1, (namespace\__loadI64($l12 + 248)));
namespace\__storeI64($l9 + 9, (namespace\__loadI64($l12 + 256)));
namespace\__storeI64($l9 + 17, (namespace\__loadI64($l12 + 264)));
namespace\__storeI64($l9 + 24, (namespace\__loadI64($l12 + 271)));
$l13 = 0;
goto B29;
B885:
if ((($l28 < 1))) { goto B855; }
namespace\f64($l21);
B855:
if (($l29)) { goto B931; }
namespace\__storeI328($l12 + 512, 0);
F1824::run(($l12 + 456) & 0xFFFFFFFF, ($l12 + 768) & 0xFFFFFFFF, $l2, $l3, $l4, $l5, $l6, $l7, $l8, ($l12 + 512) & 0xFFFFFFFF, $l10, $l17);
if ((((namespace\__loadI64($l12 + 784)) < 1))) { goto B936; }
namespace\f64(($l12 + 768) & 0xFFFFFFFF);
B936:
if ((((namespace\__loadI328U($l12 + 456)) === 0))) { goto B930; }
if ((((namespace\__loadI328U($l12 + 512)) !== 1))) { goto B945; }
F1026::run(($l12 + 512) & 0xFFFFFFFF);
B945:
$l28 = (namespace\__loadI64($l20 + 16));
namespace\__storeI64($l12 + 504, $l28);
$l31 = (namespace\__loadI64($l20 + 8));
namespace\__storeI64($l12 + 496, $l31);
namespace\__storeI64($l12 + 488, (namespace\__loadI64($l20)));
$l13 = (int)(($l28 < -6917529027641081856));
$l31 = ($l13) ? (((($l28 >> 56) & 255)) & 31) : $l31;
if ((((65536 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN)))) { goto B959; }
$l33 = (namespace\__loadI64($l10));
if ((!namespace\__ltu64(((\is_int($v64 = 65536 - $l31) ? $v64 : namespace\__sub64(65536, $l31))), $l33))) { goto B929; }
B959:
if ((($l28 < 1))) { goto B969; }
namespace\f64(($l12 + 488) & 0xFFFFFFFF);
B969:
if ((((namespace\__loadI64($l12 + 856)) === 0))) { goto B974; }
namespace\f85((namespace\__loadI6432U($l12 + 840)));
B974:
namespace\__storeI328($l10 + 12, 1);
$l13 = 0;
goto B29;
B931:
if ((((namespace\__loadI64($l12 + 784)) < 1))) { goto B985; }
namespace\f64(($l12 + 768) & 0xFFFFFFFF);
B985:
$l13 = 0;
if ((((namespace\__loadI64($l12 + 856)) === 0))) { goto B29; }
namespace\f85((namespace\__loadI6432U($l12 + 840)));
goto B29;
B930:
if ((((namespace\__loadI64($l12 + 856)) === 0))) { goto B999; }
namespace\f85((namespace\__loadI6432U($l12 + 840)));
B999:
$l13 = 0;
if ((((namespace\__loadI328U($l12 + 512)) === 0))) { goto B29; }
namespace\__storeI64($l12 + 271, (namespace\__loadI64($l12 + 536)));
namespace\__storeI64($l12 + 263, (namespace\__loadI64($l12 + 528)));
namespace\__storeI64($l12 + 255, (namespace\__loadI64($l12 + 520)));
if ((((namespace\__loadI328U($l9)) !== 1))) { goto B1016; }
F1026::run($l9);
B1016:
namespace\__storeI328($l9, 1);
namespace\__storeI64($l9 + 1, (namespace\__loadI64($l12 + 248)));
namespace\__storeI64($l9 + 9, (namespace\__loadI64($l12 + 256)));
namespace\__storeI64($l9 + 17, (namespace\__loadI64($l12 + 264)));
namespace\__storeI64($l9 + 24, (namespace\__loadI64($l12 + 271)));
goto B29;
B929:
namespace\__storeI64($l10, (\is_int($v64 = $l33 + $l31) ? $v64 : namespace\__add64($l33, $l31)));
$t290 = namespace\__loadI32($l12 + 488);
namespace\f98(($l12 + 840) & 0xFFFFFFFF, ($l13) ? (($l12 + 488) & 0xFFFFFFFF) : $t290, $l31);
if ((((namespace\__loadI64($l12 + 504)) < 1))) { goto B86; }
$l13 = ($l12 + 488) & 0xFFFFFFFF;
B87:
namespace\f64($l13);
B86:
$l28 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
if ((($l28 !== 0))) { goto B85; }
namespace\f45(1745679537, 647);
namespace\__trap();
B85:
$l27 = 0;
continue 1;
}
B29:
namespace\__storeI328($l0, $l13);
$__bloodpdfEngineG0 = ($l12 + 864) & 0xFFFFFFFF;
}
}
