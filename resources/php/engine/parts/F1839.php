<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1839 {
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
$l12 = ($__bloodpdfEngineG0 - 864) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
$l13 = 1;
if (((F1395::run($l1)) & 1)) { goto B29; }
$l11 = ($l0 + 8) & 0xFFFFFFFF;
namespace\__storeI64($l11 + 16, (namespace\__loadI64($l1 + 16)));
namespace\__storeI64($l11 + 8, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l11, (namespace\__loadI64($l1)));
$l14 = (namespace\__loadI64($l0 + 24));
if ((($l14 > 0))) { goto B40; }
if ((($l14 !== -5764607523034234880))) { goto B28; }
B40:
namespace\f115($l11);
goto B28;
B29:
$l13 = 0;
if ((($l11 > 31))) { goto B28; }
if (((namespace\__loadI328U($l10 + 12)) & 1)) { goto B28; }
if ((((namespace\__loadI32($l7 + 272)) > 65535))) { goto B28; }
$t13 = namespace\__loadI64($l7 + 256);
if ((((4194303 ^ \PHP_INT_MIN) < ($t13 ^ \PHP_INT_MIN)))) { goto B28; }
$l15 = ((($l12 + 328) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l14 = (namespace\__loadI64($l1 + 16));
$t16 = namespace\__loadI64($l1 + 8);
$l13 = (int)(($l14 < -6917529027641081856));
$l16 = ($l13) ? (((($l14 >> 56) & 255)) & 31) : $t16;
namespace\f93(($l12 + 840) & 0xFFFFFFFF, $l16);
$t17 = namespace\__loadI32($l1);
$l17 = ($l13) ? $l1 : $t17;
$l18 = ($l11 + 1) & 0xFFFFFFFF;
$l19 = ((($l12 + 456) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l20 = ((($l12 + 736) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l21 = ((($l12 + 680) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l22 = ((($l12 + 568) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l23 = ((($l12 + 624) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l24 = (namespace\__loadI64($l8 + 8));
$l25 = (namespace\__loadI32($l8));
$l26 = 0;
$l27 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l13 = ($l17 + (($l27 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l28 = $l26 & 255;
$l14 = $l27;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l14 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B110; }
$l11 = (namespace\__loadI328U($l13));
if ((($l28 === 0))) { goto B111; }
$l29 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
if ((($l11 !== 92))) { goto B121; }
if ((!(($l29 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B121; }
namespace\f95(($l12 + 840) & 0xFFFFFFFF, 92);
$t25 = namespace\__loadI328U((($l13 + 1) & 0xFFFFFFFF));
namespace\f95(($l12 + 840) & 0xFFFFFFFF, $t25);
$l13 = ($l13 + 2) & 0xFFFFFFFF;
$l14 = (\is_int($v64 = $l14 + 2) ? $v64 : namespace\__add64($l14, 2));
continue 1;
B121:
break;
}
namespace\f95(($l12 + 840) & 0xFFFFFFFF, $l11);
$l26 = (($l11 === $l28)) ? 0 : $l26;
$l27 = $l29;
continue 1;
B111:
if ((($l11 === 34))) { goto B109; }
if ((($l11 === 39))) { goto B109; }
if ((($l27 === 0))) { goto B145; }
$l11 = (namespace\__loadI328U((($l13 + 4294967295) & 0xFFFFFFFF)));
if (((F1840::run($l11)) & 1)) { goto B144; }
if ((($l11 === 45))) { goto B144; }
if ((($l11 === 95))) { goto B144; }
B145:
$l30 = (\is_int($v64 = $l27 + 4) ? $v64 : namespace\__add64($l27, 4));
if (((($l16 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { goto B144; }
namespace\f67(($l12 + 176) & 0xFFFFFFFF, $l1, $l27, $l30);
$l14 = (namespace\__loadI64($l12 + 192));
namespace\__storeI64($l12 + 448, $l14);
namespace\__storeI64($l12 + 440, (namespace\__loadI64($l12 + 184)));
namespace\__storeI64($l12 + 432, (namespace\__loadI64($l12 + 176)));
$l11 = (F421::run(($l12 + 432) & 0xFFFFFFFF, 1223032));
if ((($l14 < 1))) { goto B171; }
namespace\f64(($l12 + 432) & 0xFFFFFFFF);
B171:
if (((($l11 & 1) === 0))) { goto B144; }
$l26 = 1;
$l11 = 0;
$l27 = $l30;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l28 = $l11;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l13 = ($l17 + (($l27 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l14 = $l27;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l14 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B187; }
if (((($l26 >= 0x80000000 ? $l26 - 0x100000000 : $l26) < namespace\__s32(1)))) { goto B187; }
$l11 = (namespace\__loadI328U($l13));
$l31 = $l28 & 255;
if ((($l31 === 0))) { goto B192; }
$l29 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
if ((($l11 !== 92))) { goto B205; }
if ((!(($l29 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B205; }
$l13 = ($l13 + 2) & 0xFFFFFFFF;
$l14 = (\is_int($v64 = $l14 + 2) ? $v64 : namespace\__add64($l14, 2));
continue 1;
B205:
break;
}
$l28 = (($l11 === $l31)) ? 0 : $l28;
$l27 = $l29;
continue 1;
B192:
break;
}
$t47 = ($l11 + 4294967262) & 0xFFFFFFFF;
if ($t47 === 0) { goto B222; } elseif ($t47 === 1) { goto B223; } elseif ($t47 === 2) { goto B223; } elseif ($t47 === 3) { goto B223; } elseif ($t47 === 4) { goto B223; } elseif ($t47 === 5) { goto B222; } elseif ($t47 === 6) { goto B225; } elseif ($t47 === 7) { goto B224; } else { goto B223; }
B225:
$l13 = ($l26 + 1) & 0xFFFFFFFF;
if (((($l13 >= 0x80000000 ? $l13 - 0x100000000 : $l13) < ($l26 >= 0x80000000 ? $l26 - 0x100000000 : $l26)))) { goto B108; }
$l11 = 0;
$l26 = $l13;
goto B222;
B224:
$l11 = 0;
$l26 = ($l26 + 4294967295) & 0xFFFFFFFF;
if (($l26)) { goto B222; }
$l14 = $l27;
goto B183;
B223:
$l11 = 0;
B222:
$l27 = (\is_int($v64 = $l27 + 1) ? $v64 : namespace\__add64($l27, 1));
continue 1;
B187:
break;
}
if (($l26)) { goto B182; }
B183:
namespace\f67(($l12 + 152) & 0xFFFFFFFF, $l1, $l30, $l14);
$l29 = (namespace\__loadI64($l12 + 168));
namespace\__storeI64($l12 + 832, $l29);
$l27 = (namespace\__loadI64($l12 + 160));
namespace\__storeI64($l12 + 824, $l27);
namespace\__storeI32($l12 + 820, (namespace\__loadI32($l12 + 156)));
$l13 = (namespace\__loadI32($l12 + 152));
namespace\__storeI32($l12 + 816, $l13);
$l11 = (int)(($l29 < -6917529027641081856));
$l27 = ($l11) ? (((($l29 >> 56) & 255)) & 31) : $l27;
$l32 = ($l11) ? (($l12 + 816) & 0xFFFFFFFF) : $l13;
$l33 = 0;
$l34 = 0;
$l11 = 0;
goto B181;
B182:
$l13 = 0;
if ((((namespace\__loadI64($l12 + 856)) === 0))) { goto B28; }
namespace\f80((namespace\__loadI6432U($l12 + 840)));
goto B28;
B181:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l28 = $l11;
$l13 = ($l32 + (($l33 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l29 = $l33;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l26 = (int)(!(($l29 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN)));
if (($l26)) { goto B282; }
$l11 = (namespace\__loadI328U($l13));
$l31 = $l28 & 255;
if ((($l31 === 0))) { goto B288; }
$l30 = (\is_int($v64 = $l29 + 1) ? $v64 : namespace\__add64($l29, 1));
if ((($l11 !== 92))) { goto B300; }
$l13 = ($l13 + 2) & 0xFFFFFFFF;
$l29 = (\is_int($v64 = $l29 + 2) ? $v64 : namespace\__add64($l29, 2));
if (((($l30 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN)))) { continue 1; }
B300:
break;
}
$l11 = (($l11 === $l31)) ? 0 : $l28;
$l33 = $l30;
continue 1;
B288:
$t63 = ($l11 + 4294967262) & 0xFFFFFFFF;
if ($t63 === 0) { goto B315; } elseif ($t63 === 1) { goto B316; } elseif ($t63 === 2) { goto B316; } elseif ($t63 === 3) { goto B316; } elseif ($t63 === 4) { goto B316; } elseif ($t63 === 5) { goto B315; } elseif ($t63 === 6) { goto B318; } elseif ($t63 === 7) { goto B317; } else { goto B316; }
B318:
$l13 = ($l34 + 1) & 0xFFFFFFFF;
if (((($l13 >= 0x80000000 ? $l13 - 0x100000000 : $l13) < ($l34 >= 0x80000000 ? $l34 - 0x100000000 : $l34)))) { goto B107; }
$l11 = 0;
$l34 = $l13;
goto B315;
B317:
$l11 = 0;
$l34 = ($l34 - ((int)((($l34 >= 0x80000000 ? $l34 - 0x100000000 : $l34) > namespace\__s32(0))))) & 0xFFFFFFFF;
goto B315;
B316:
$l13 = (int)(($l11 !== 44));
$l11 = 0;
if (($l13)) { goto B315; }
if ((($l34 === 0))) { goto B314; }
B315:
$l33 = (\is_int($v64 = $l33 + 1) ? $v64 : namespace\__add64($l33, 1));
continue 1;
B314:
break;
}
namespace\f67(($l12 + 104) & 0xFFFFFFFF, ($l12 + 816) & 0xFFFFFFFF, 0, $l33);
namespace\__storeI64($l12 + 424, (namespace\__loadI64($l12 + 120)));
namespace\__storeI64($l12 + 416, (namespace\__loadI64($l12 + 112)));
namespace\__storeI64($l12 + 408, (namespace\__loadI64($l12 + 104)));
namespace\f65(($l12 + 80) & 0xFFFFFFFF, ($l12 + 408) & 0xFFFFFFFF);
$l30 = (namespace\__loadI64($l12 + 96));
$l35 = (namespace\__loadI64($l12 + 88));
$l13 = (namespace\__loadI32($l12 + 84));
$l11 = (namespace\__loadI32($l12 + 80));
if ((((namespace\__loadI64($l12 + 424)) < 1))) { goto B281; }
namespace\f64(($l12 + 408) & 0xFFFFFFFF);
goto B281;
B282:
namespace\f65(($l12 + 128) & 0xFFFFFFFF, ($l12 + 816) & 0xFFFFFFFF);
$l33 = 0;
$l30 = (namespace\__loadI64($l12 + 144));
$l35 = (namespace\__loadI64($l12 + 136));
$l13 = (namespace\__loadI32($l12 + 132));
$l11 = (namespace\__loadI32($l12 + 128));
B281:
namespace\__storeI32($l12 + 792, $l11);
namespace\__storeI32($l12 + 796, $l13);
namespace\__storeI64($l12 + 800, $l35);
namespace\__storeI64($l12 + 808, $l30);
if ((!(($l29 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN)))) { goto B384; }
$l29 = (namespace\__loadI64($l12 + 832));
$t82 = namespace\__loadI64($l12 + 824);
namespace\f67(($l12 + 56) & 0xFFFFFFFF, ($l12 + 816) & 0xFFFFFFFF, (\is_int($v64 = $l33 + 1) ? $v64 : namespace\__add64($l33, 1)), (($l29 < -6917529027641081856)) ? (((($l29 >> 56) & 255)) & 31) : $t82);
$l29 = (namespace\__loadI64($l12 + 72));
$l27 = (namespace\__loadI64($l12 + 64));
$l13 = (namespace\__loadI32($l12 + 60));
$l11 = (namespace\__loadI32($l12 + 56));
if ((((namespace\__loadI64($l12 + 832)) < 1))) { goto B399; }
namespace\f64(($l12 + 816) & 0xFFFFFFFF);
B399:
namespace\__storeI64($l12 + 400, $l29);
namespace\__storeI64($l12 + 392, $l27);
namespace\__storeI32($l12 + 388, $l13);
namespace\__storeI32($l12 + 384, $l11);
namespace\f65(($l12 + 32) & 0xFFFFFFFF, ($l12 + 384) & 0xFFFFFFFF);
$l29 = (namespace\__loadI64($l12 + 48));
$l27 = (namespace\__loadI64($l12 + 40));
$l13 = (namespace\__loadI32($l12 + 36));
$l11 = (namespace\__loadI32($l12 + 32));
if ((((namespace\__loadI64($l12 + 400)) < 1))) { goto B382; }
$l28 = ($l12 + 384) & 0xFFFFFFFF;
goto B383;
B384:
$l27 = 0;
$l13 = 0;
$l11 = 1098293;
if ((((namespace\__loadI64($l12 + 832)) >= 1))) { goto B427; }
$l29 = 0;
goto B382;
B427:
$l28 = ($l12 + 816) & 0xFFFFFFFF;
$l29 = 0;
B383:
namespace\f64($l28);
B382:
namespace\__storeI64($l12 + 784, $l29);
namespace\__storeI64($l12 + 776, $l27);
namespace\__storeI32($l12 + 772, $l13);
namespace\__storeI32($l12 + 768, $l11);
$l13 = (namespace\__loadI32($l10 + 8));
if ((($l13 > 1023))) { goto B444; }
$l11 = (namespace\__loadI32($l7 + 272));
if ((($l11 < 65536))) { goto B443; }
B444:
if ((($l29 < 1))) { goto B454; }
namespace\f64(($l12 + 768) & 0xFFFFFFFF);
B454:
if ((($l30 < 1))) { goto B459; }
namespace\f64(($l12 + 792) & 0xFFFFFFFF);
B459:
if ((((namespace\__loadI64($l12 + 856)) === 0))) { goto B464; }
namespace\f80((namespace\__loadI6432U($l12 + 840)));
B464:
namespace\__storeI328($l10 + 12, 1);
$l13 = 0;
goto B28;
B443:
namespace\__storeI32($l7 + 272, ($l11 + 1) & 0xFFFFFFFF);
namespace\__storeI32($l10 + 8, ($l13 + 1) & 0xFFFFFFFF);
namespace\__storeI64($l12 + 360, (namespace\__loadI64($l12 + 792)));
namespace\__storeI64($l12 + 368, (namespace\__loadI64($l12 + 800)));
$l29 = (namespace\__loadI64($l12 + 808));
namespace\__storeI64($l12 + 376, $l29);
if ((($l29 > 0))) { goto B485; }
if ((($l29 !== -5764607523034234880))) { goto B484; }
B485:
namespace\f115(($l12 + 360) & 0xFFFFFFFF);
$l29 = (namespace\__loadI64($l12 + 376));
B484:
$l13 = (F1679::run($l25, $l24, ($l12 + 360) & 0xFFFFFFFF));
if ((($l29 < 1))) { goto B497; }
namespace\f64(($l12 + 360) & 0xFFFFFFFF);
B497:
if (((($l13 & 1) === 0))) { goto B502; }
if ((((namespace\__loadI64($l12 + 784)) < 1))) { goto B505; }
namespace\f64(($l12 + 768) & 0xFFFFFFFF);
B505:
if ((((namespace\__loadI64($l12 + 856)) === 0))) { goto B511; }
namespace\f80((namespace\__loadI6432U($l12 + 840)));
B511:
namespace\__storeI64($l15 + 16, (namespace\__loadI64($l12 + 808)));
namespace\__storeI64($l15 + 8, (namespace\__loadI64($l12 + 800)));
namespace\__storeI64($l15, (namespace\__loadI64($l12 + 792)));
$l14 = (namespace\__loadI64($l12 + 352));
if ((($l14 > 0))) { goto B525; }
if ((($l14 !== -5764607523034234880))) { goto B524; }
B525:
namespace\f115($l15);
B524:
if ((($l30 < 1))) { goto B535; }
namespace\f64(($l12 + 792) & 0xFFFFFFFF);
B535:
namespace\__storeI328($l12 + 328, 1);
if ((((namespace\__loadI328U($l9)) !== 1))) { goto B541; }
F914::run($l9);
B541:
namespace\__storeI64($l9 + 24, (namespace\__loadI64($l12 + 352)));
namespace\__storeI64($l9 + 16, (namespace\__loadI64($l12 + 344)));
namespace\__storeI64($l9 + 8, (namespace\__loadI64($l12 + 336)));
namespace\__storeI64($l9, (namespace\__loadI64($l12 + 328)));
$l13 = 0;
goto B28;
B502:
if ((($l6 !== 4294967295))) { goto B559; }
F1834::run(($l12 + 680) & 0xFFFFFFFF, $l2, $l3, ($l12 + 792) & 0xFFFFFFFF);
goto B558;
B559:
F1835::run(($l12 + 680) & 0xFFFFFFFF, $l4, $l5, $l6, $l7, ($l12 + 792) & 0xFFFFFFFF);
B558:
namespace\__storeI328($l12 + 736, 0);
if ((((namespace\__loadI328U($l12 + 680)) === 0))) { goto B568; }
namespace\__storeI64($l12 + 728, (namespace\__loadI64($l21 + 16)));
namespace\__storeI64($l12 + 720, (namespace\__loadI64($l21 + 8)));
namespace\__storeI64($l12 + 712, (namespace\__loadI64($l21)));
namespace\__storeI64($l12 + 304, (namespace\__loadI64($l8)));
namespace\__storeI64($l12 + 312, (namespace\__loadI64($l8 + 8)));
namespace\__storeI64($l12 + 320, (namespace\__loadI64($l8 + 16)));
F1034::run(($l12 + 304) & 0xFFFFFFFF);
namespace\__storeI64($l12 + 672, (namespace\__loadI64($l12 + 320)));
namespace\__storeI64($l12 + 664, (namespace\__loadI64($l12 + 312)));
namespace\__storeI64($l12 + 656, (namespace\__loadI64($l12 + 304)));
$l29 = (namespace\__loadI64($l12 + 808));
namespace\__storeI64($l12 + 296, $l29);
namespace\__storeI64($l12 + 280, (namespace\__loadI64($l12 + 792)));
namespace\__storeI64($l12 + 288, (namespace\__loadI64($l12 + 800)));
if ((($l29 > 0))) { goto B106; }
if ((($l29 === -5764607523034234880))) { goto B106; }
goto B105;
B568:
if ((($l30 < 1))) { goto B104; }
namespace\f64(($l12 + 792) & 0xFFFFFFFF);
goto B104;
B144:
$l14 = (namespace\__loadI64($l10));
if ((((65535 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B610; }
$l29 = (namespace\__loadI64($l7 + 256));
if (((($l29 ^ \PHP_INT_MIN) < (4194304 ^ \PHP_INT_MIN)))) { goto B609; }
B610:
if ((((namespace\__loadI64($l12 + 856)) === 0))) { goto B620; }
namespace\f80((namespace\__loadI6432U($l12 + 840)));
B620:
namespace\__storeI328($l10 + 12, 1);
$l13 = 0;
goto B28;
B609:
namespace\__storeI64($l7 + 256, (\is_int($v64 = $l29 + 1) ? $v64 : namespace\__add64($l29, 1)));
namespace\__storeI64($l10, (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1)));
$t158 = namespace\__loadI328U($l13);
namespace\f95(($l12 + 840) & 0xFFFFFFFF, $t158);
$l27 = (\is_int($v64 = $l27 + 1) ? $v64 : namespace\__add64($l27, 1));
goto B89;
B110:
$l28 = (namespace\__loadI32($l12 + 840));
$l14 = (namespace\__loadI64($l12 + 848));
F706::run(($l12 + 200) & 0xFFFFFFFF, (($l14 === 0)) ? 1299584 : $l28, $l14);
$l13 = (namespace\__loadI32($l12 + 200));
$l11 = (namespace\__loadI32($l12 + 204));
$l14 = (namespace\__loadI64($l12 + 208));
namespace\__storeI64($l0 + 24, (namespace\__loadI64($l12 + 216)));
namespace\__storeI64($l0 + 16, $l14);
namespace\__storeI32($l0 + 12, $l11);
namespace\__storeI32($l0 + 8, $l13);
$l13 = 1;
if ((((namespace\__loadI64($l12 + 856)) === 0))) { goto B28; }
namespace\f80($l28);
goto B28;
B109:
namespace\f95(($l12 + 840) & 0xFFFFFFFF, $l11);
$l27 = (\is_int($v64 = $l27 + 1) ? $v64 : namespace\__add64($l27, 1));
$l26 = $l11;
continue 1;
B108:
namespace\f45(1745679537, 250);
namespace\__trap();
B107:
namespace\f45(1745679537, 364);
namespace\__trap();
B106:
namespace\f115(($l12 + 280) & 0xFFFFFFFF);
B105:
$l13 = (namespace\f69(($l12 + 656) & 0xFFFFFFFF, 24, 3491359075));
namespace\__storeI64($l13 + 16, (namespace\__loadI64($l12 + 296)));
namespace\__storeI64($l13 + 8, (namespace\__loadI64($l12 + 288)));
namespace\__storeI64($l13, (namespace\__loadI64($l12 + 280)));
F1839::run(($l12 + 248) & 0xFFFFFFFF, ($l12 + 712) & 0xFFFFFFFF, $l2, $l3, $l4, $l5, $l6, $l7, ($l12 + 656) & 0xFFFFFFFF, ($l12 + 736) & 0xFFFFFFFF, $l10, $l18);
$t171 = namespace\__loadI32($l12 + 656);
$t172 = namespace\__loadI64($l12 + 664);
$t173 = namespace\__loadI64($l12 + 672);
namespace\f315($t171, $t172, $t173);
namespace\__storeI64($l12 + 648, (namespace\__loadI64($l12 + 272)));
namespace\__storeI64($l12 + 640, (namespace\__loadI64($l12 + 264)));
namespace\__storeI64($l12 + 632, (namespace\__loadI64($l12 + 256)));
namespace\__storeI64($l12 + 624, (namespace\__loadI64($l12 + 248)));
if ((($l6 === 4294967295))) { goto B102; }
$l13 = (F1395::run(($l12 + 712) & 0xFFFFFFFF));
if ((((namespace\__loadI64($l12 + 728)) < 1))) { goto B699; }
namespace\f64(($l12 + 712) & 0xFFFFFFFF);
B699:
if (((($l13 & 1) === 0))) { goto B103; }
if ((((namespace\__loadI328U($l12 + 624)) === 0))) { goto B100; }
F1841::run(($l12 + 8) & 0xFFFFFFFF, $l4, $l5, $l6, $l7, ($l12 + 792) & 0xFFFFFFFF, $l23);
$l29 = (namespace\__loadI64($l12 + 24));
$l27 = (namespace\__loadI64($l12 + 16));
$l11 = (namespace\__loadI32($l12 + 12));
$l13 = (namespace\__loadI32($l12 + 8));
if ((((namespace\__loadI328U($l12 + 624)) !== 1))) { goto B719; }
F914::run(($l12 + 624) & 0xFFFFFFFF);
B719:
if ((($l30 < 1))) { goto B725; }
namespace\f64(($l12 + 792) & 0xFFFFFFFF);
B725:
namespace\__storeI32($l12 + 604, $l11);
namespace\__storeI32($l12 + 600, $l13);
namespace\__storeI64($l12 + 616, $l29);
namespace\__storeI64($l12 + 608, $l27);
$l11 = (int)(($l29 < -6917529027641081856));
if ((((($l11) ? (((($l29 >> 56) & 255)) & 31) : $l27) !== 19))) { goto B101; }
if (((namespace\f21(($l11) ? (($l12 + 600) & 0xFFFFFFFF) : $l13, 1061126, 19)))) { goto B101; }
if ((($l29 < 1))) { goto B104; }
namespace\f64(($l12 + 600) & 0xFFFFFFFF);
B104:
$l11 = 0;
namespace\__storeI328($l12 + 568, 0);
goto B97;
B103:
if ((($l30 < 1))) { goto B98; }
goto B99;
B102:
if ((((namespace\__loadI64($l12 + 728)) < 1))) { goto B752; }
namespace\f64(($l12 + 712) & 0xFFFFFFFF);
B752:
if ((($l30 >= 1))) { goto B99; }
goto B98;
B101:
namespace\__storeI64($l22, (namespace\__loadI64($l12 + 600)));
namespace\__storeI64($l22 + 8, (namespace\__loadI64($l12 + 608)));
namespace\__storeI64($l22 + 16, (namespace\__loadI64($l12 + 616)));
namespace\__storeI328($l12 + 568, 1);
if (((namespace\__loadI328U($l10 + 12)))) { goto B96; }
$l13 = (namespace\__loadI328U($l12 + 736));
goto B93;
B100:
if ((($l30 < 1))) { goto B98; }
B99:
namespace\f64(($l12 + 792) & 0xFFFFFFFF);
B98:
namespace\__storeI64($l12 + 592, (namespace\__loadI64($l12 + 648)));
namespace\__storeI64($l12 + 584, (namespace\__loadI64($l12 + 640)));
namespace\__storeI64($l12 + 576, (namespace\__loadI64($l12 + 632)));
$l29 = (namespace\__loadI64($l12 + 624));
namespace\__storeI64($l12 + 568, $l29);
$l11 = ($l29 & 0xFFFFFFFF);
B97:
if ((((namespace\__loadI328U($l10 + 12)) === 0))) { goto B94; }
if (((($l11 & 255) !== 1))) { goto B95; }
B96:
F914::run(($l12 + 568) & 0xFFFFFFFF);
B95:
if ((((namespace\__loadI328U($l12 + 736)) !== 1))) { goto B800; }
F914::run(($l12 + 736) & 0xFFFFFFFF);
B800:
if ((((namespace\__loadI64($l12 + 784)) < 1))) { goto B806; }
namespace\f64(($l12 + 768) & 0xFFFFFFFF);
B806:
$l13 = 0;
if ((((namespace\__loadI64($l12 + 856)) === 0))) { goto B28; }
namespace\f80((namespace\__loadI6432U($l12 + 840)));
goto B28;
B94:
$l13 = (namespace\__loadI328U($l12 + 736));
if (((($l11 & 255) === 0))) { goto B92; }
B93:
if (((($l13 & 255) !== 1))) { goto B825; }
F914::run(($l12 + 736) & 0xFFFFFFFF);
B825:
if ((((namespace\__loadI64($l12 + 784)) < 1))) { goto B830; }
namespace\f64(($l12 + 768) & 0xFFFFFFFF);
B830:
$l27 = (namespace\__loadI64($l22 + 16));
namespace\__storeI64($l12 + 560, $l27);
$l29 = (namespace\__loadI64($l22 + 8));
namespace\__storeI64($l12 + 552, $l29);
namespace\__storeI64($l12 + 544, (namespace\__loadI64($l22)));
$l13 = (int)(($l27 < -6917529027641081856));
$l29 = ($l13) ? (((($l27 >> 56) & 255)) & 31) : $l29;
if ((((65536 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN)))) { goto B845; }
$l30 = (namespace\__loadI64($l10));
if ((namespace\__ltu64(((\is_int($v64 = 65536 - $l29) ? $v64 : namespace\__sub64(65536, $l29))), $l30))) { goto B845; }
$l33 = (namespace\__loadI64($l7 + 256));
if ((!namespace\__ltu64(((\is_int($v64 = 4194304 - $l29) ? $v64 : namespace\__sub64(4194304, $l29))), $l33))) { goto B844; }
B845:
if ((($l27 < 1))) { goto B859; }
namespace\f64(($l12 + 544) & 0xFFFFFFFF);
B859:
if ((((namespace\__loadI64($l12 + 856)) === 0))) { goto B864; }
namespace\f80((namespace\__loadI6432U($l12 + 840)));
B864:
namespace\__storeI328($l10 + 12, 1);
$l13 = 0;
goto B28;
B844:
namespace\__storeI64($l7 + 256, (\is_int($v64 = $l33 + $l29) ? $v64 : namespace\__add64($l33, $l29)));
namespace\__storeI64($l10, (\is_int($v64 = $l30 + $l29) ? $v64 : namespace\__add64($l30, $l29)));
$t238 = namespace\__loadI32($l12 + 544);
namespace\f94(($l12 + 840) & 0xFFFFFFFF, ($l13) ? (($l12 + 544) & 0xFFFFFFFF) : $t238, $l29);
if ((((namespace\__loadI64($l12 + 560)) < 1))) { goto B90; }
$l13 = ($l12 + 544) & 0xFFFFFFFF;
goto B91;
B92:
if (((($l13 & 255) === 0))) { goto B885; }
namespace\__storeI64($l12 + 224, (namespace\__loadI64($l20)));
namespace\__storeI64($l12 + 232, (namespace\__loadI64($l20 + 8)));
$l29 = (namespace\__loadI64($l20 + 16));
namespace\__storeI64($l12 + 240, $l29);
$l27 = (namespace\__loadI64($l12 + 760));
if ((($l29 > 0))) { goto B898; }
if ((($l29 !== -5764607523034234880))) { goto B897; }
B898:
namespace\f115(($l12 + 224) & 0xFFFFFFFF);
$l29 = (namespace\__loadI64($l12 + 240));
B897:
$l13 = (F1679::run($l25, $l24, ($l12 + 224) & 0xFFFFFFFF));
if ((($l29 < 1))) { goto B910; }
namespace\f64(($l12 + 224) & 0xFFFFFFFF);
B910:
if (((($l13 & 1) === 0))) { goto B915; }
if ((((namespace\__loadI64($l12 + 784)) < 1))) { goto B918; }
namespace\f64(($l12 + 768) & 0xFFFFFFFF);
B918:
if ((((namespace\__loadI64($l12 + 856)) === 0))) { goto B924; }
namespace\f80((namespace\__loadI6432U($l12 + 840)));
B924:
namespace\__storeI64($l12 + 271, (namespace\__loadI64($l20 + 16)));
namespace\__storeI64($l12 + 263, (namespace\__loadI64($l20 + 8)));
namespace\__storeI64($l12 + 255, (namespace\__loadI64($l20)));
if ((((namespace\__loadI328U($l9)) !== 1))) { goto B937; }
F914::run($l9);
B937:
namespace\__storeI328($l9, 1);
namespace\__storeI64($l9 + 1, (namespace\__loadI64($l12 + 248)));
namespace\__storeI64($l9 + 9, (namespace\__loadI64($l12 + 256)));
namespace\__storeI64($l9 + 17, (namespace\__loadI64($l12 + 264)));
namespace\__storeI64($l9 + 24, (namespace\__loadI64($l12 + 271)));
$l13 = 0;
goto B28;
B915:
if ((($l27 < 1))) { goto B885; }
namespace\f64($l20);
B885:
if (($l26)) { goto B961; }
namespace\__storeI328($l12 + 512, 0);
F1839::run(($l12 + 456) & 0xFFFFFFFF, ($l12 + 768) & 0xFFFFFFFF, $l2, $l3, $l4, $l5, $l6, $l7, $l8, ($l12 + 512) & 0xFFFFFFFF, $l10, $l18);
if ((((namespace\__loadI64($l12 + 784)) < 1))) { goto B966; }
namespace\f64(($l12 + 768) & 0xFFFFFFFF);
B966:
if ((((namespace\__loadI328U($l12 + 456)) === 0))) { goto B960; }
if ((((namespace\__loadI328U($l12 + 512)) !== 1))) { goto B975; }
F914::run(($l12 + 512) & 0xFFFFFFFF);
B975:
$l27 = (namespace\__loadI64($l19 + 16));
namespace\__storeI64($l12 + 504, $l27);
$l29 = (namespace\__loadI64($l19 + 8));
namespace\__storeI64($l12 + 496, $l29);
namespace\__storeI64($l12 + 488, (namespace\__loadI64($l19)));
$l13 = (int)(($l27 < -6917529027641081856));
$l29 = ($l13) ? (((($l27 >> 56) & 255)) & 31) : $l29;
if ((((65536 ^ \PHP_INT_MIN) < ($l29 ^ \PHP_INT_MIN)))) { goto B989; }
$l30 = (namespace\__loadI64($l10));
if ((namespace\__ltu64(((\is_int($v64 = 65536 - $l29) ? $v64 : namespace\__sub64(65536, $l29))), $l30))) { goto B989; }
$l33 = (namespace\__loadI64($l7 + 256));
if ((!namespace\__ltu64(((\is_int($v64 = 4194304 - $l29) ? $v64 : namespace\__sub64(4194304, $l29))), $l33))) { goto B959; }
B989:
if ((($l27 < 1))) { goto B1003; }
namespace\f64(($l12 + 488) & 0xFFFFFFFF);
B1003:
if ((((namespace\__loadI64($l12 + 856)) === 0))) { goto B1008; }
namespace\f80((namespace\__loadI6432U($l12 + 840)));
B1008:
namespace\__storeI328($l10 + 12, 1);
$l13 = 0;
goto B28;
B961:
if ((((namespace\__loadI64($l12 + 784)) < 1))) { goto B1019; }
namespace\f64(($l12 + 768) & 0xFFFFFFFF);
B1019:
$l13 = 0;
if ((((namespace\__loadI64($l12 + 856)) === 0))) { goto B28; }
namespace\f80((namespace\__loadI6432U($l12 + 840)));
goto B28;
B960:
if ((((namespace\__loadI64($l12 + 856)) === 0))) { goto B1033; }
namespace\f80((namespace\__loadI6432U($l12 + 840)));
B1033:
$l13 = 0;
if ((((namespace\__loadI328U($l12 + 512)) === 0))) { goto B28; }
namespace\__storeI64($l12 + 271, (namespace\__loadI64($l12 + 536)));
namespace\__storeI64($l12 + 263, (namespace\__loadI64($l12 + 528)));
namespace\__storeI64($l12 + 255, (namespace\__loadI64($l12 + 520)));
if ((((namespace\__loadI328U($l9)) !== 1))) { goto B1050; }
F914::run($l9);
B1050:
namespace\__storeI328($l9, 1);
namespace\__storeI64($l9 + 1, (namespace\__loadI64($l12 + 248)));
namespace\__storeI64($l9 + 9, (namespace\__loadI64($l12 + 256)));
namespace\__storeI64($l9 + 17, (namespace\__loadI64($l12 + 264)));
namespace\__storeI64($l9 + 24, (namespace\__loadI64($l12 + 271)));
goto B28;
B959:
namespace\__storeI64($l7 + 256, (\is_int($v64 = $l33 + $l29) ? $v64 : namespace\__add64($l33, $l29)));
namespace\__storeI64($l10, (\is_int($v64 = $l30 + $l29) ? $v64 : namespace\__add64($l30, $l29)));
$t305 = namespace\__loadI32($l12 + 488);
namespace\f94(($l12 + 840) & 0xFFFFFFFF, ($l13) ? (($l12 + 488) & 0xFFFFFFFF) : $t305, $l29);
if ((((namespace\__loadI64($l12 + 504)) < 1))) { goto B90; }
$l13 = ($l12 + 488) & 0xFFFFFFFF;
B91:
namespace\f64($l13);
B90:
$l27 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
if ((($l27 !== 0))) { goto B89; }
namespace\f45(1745679537, 705);
namespace\__trap();
B89:
$l26 = 0;
continue 1;
}
B28:
namespace\__storeI328($l0, $l13);
$__bloodpdfEngineG0 = ($l12 + 864) & 0xFFFFFFFF;
}
}
