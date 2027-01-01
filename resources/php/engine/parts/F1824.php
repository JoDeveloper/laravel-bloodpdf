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
if ((((namespace\__loadI32($l7 + 272)) > 65535))) { goto B29; }
if ((!(((namespace\__loadI64($l7 + 256)) ^ \PHP_INT_MIN) < (4194304 ^ \PHP_INT_MIN)))) { goto B29; }
$l13 = 1;
if (((F1398::run($l1)) & 1)) { goto B42; }
$l11 = ($l0 + 8) & 0xFFFFFFFF;
namespace\__storeI64($l11 + 16, (namespace\__loadI64($l1 + 16)));
namespace\__storeI64($l11 + 8, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l11, (namespace\__loadI64($l1)));
$l14 = (namespace\__loadI64($l0 + 24));
if ((($l14 > 0))) { goto B53; }
if ((($l14 !== -5764607523034234880))) { goto B29; }
B53:
namespace\f73($l11);
goto B29;
B42:
$l15 = ((($l12 + 328) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l14 = (namespace\__loadI64($l1 + 16));
$t16 = namespace\__loadI64($l1 + 8);
$l13 = (int)(($l14 < -6917529027641081856));
$l16 = ($l13) ? (((($l14 >> 56) & 255)) & 31) : $t16;
namespace\f97(($l12 + 840) & 0xFFFFFFFF, $l16);
$l17 = ($l11 + 1) & 0xFFFFFFFF;
$t17 = namespace\__loadI32($l1);
$l18 = ($l13) ? $l1 : $t17;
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
if ((!(($l14 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B112; }
$l30 = ($l18 + $l13) & 0xFFFFFFFF;
$l11 = (namespace\__loadI328U($l30));
if ((($l29 === 0))) { goto B113; }
$l31 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
if ((($l11 !== 92))) { goto B124; }
if ((!(($l31 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B124; }
namespace\f99(($l12 + 840) & 0xFFFFFFFF, 92);
$t25 = namespace\__loadI328U((($l30 + 1) & 0xFFFFFFFF));
namespace\f99(($l12 + 840) & 0xFFFFFFFF, $t25);
$l13 = ($l13 + 2) & 0xFFFFFFFF;
$l14 = (\is_int($v64 = $l14 + 2) ? $v64 : namespace\__add64($l14, 2));
continue 1;
B124:
break;
}
namespace\f99(($l12 + 840) & 0xFFFFFFFF, $l11);
$l27 = (($l11 === $l29)) ? 0 : $l27;
$l28 = $l31;
continue 1;
B113:
if ((($l11 === 34))) { goto B111; }
if ((($l11 === 39))) { goto B111; }
if ((($l28 === 0))) { goto B148; }
$l13 = (namespace\__loadI328U((($l19 + $l13) & 0xFFFFFFFF)));
if (((F1825::run($l13)) & 1)) { goto B147; }
if ((($l13 === 45))) { goto B147; }
if ((($l13 === 95))) { goto B147; }
B148:
$l32 = (\is_int($v64 = $l28 + 4) ? $v64 : namespace\__add64($l28, 4));
if (((($l16 ^ \PHP_INT_MIN) < ($l32 ^ \PHP_INT_MIN)))) { goto B147; }
namespace\f67(($l12 + 176) & 0xFFFFFFFF, $l1, $l28, $l32);
$l14 = (namespace\__loadI64($l12 + 192));
namespace\__storeI64($l12 + 448, $l14);
namespace\__storeI64($l12 + 440, (namespace\__loadI64($l12 + 184)));
namespace\__storeI64($l12 + 432, (namespace\__loadI64($l12 + 176)));
$l13 = (F440::run(($l12 + 432) & 0xFFFFFFFF, 1225384));
if ((($l14 < 1))) { goto B174; }
namespace\f64(($l12 + 432) & 0xFFFFFFFF);
B174:
if (((($l13 & 1) === 0))) { goto B147; }
$l29 = 1;
$l11 = 0;
$l28 = $l32;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l30 = $l11;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l13 = ($l18 + (($l28 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l14 = $l28;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l14 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B190; }
if (((($l29 >= 0x80000000 ? $l29 - 0x100000000 : $l29) < namespace\__s32(1)))) { goto B190; }
$l11 = (namespace\__loadI328U($l13));
$l27 = $l30 & 255;
if ((($l27 === 0))) { goto B195; }
$l31 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
if ((($l11 !== 92))) { goto B208; }
if ((!(($l31 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B208; }
$l13 = ($l13 + 2) & 0xFFFFFFFF;
$l14 = (\is_int($v64 = $l14 + 2) ? $v64 : namespace\__add64($l14, 2));
continue 1;
B208:
break;
}
$l30 = (($l11 === $l27)) ? 0 : $l30;
$l28 = $l31;
continue 1;
B195:
break;
}
$t47 = ($l11 + 4294967262) & 0xFFFFFFFF;
if ($t47 === 0) { goto B225; } elseif ($t47 === 1) { goto B226; } elseif ($t47 === 2) { goto B226; } elseif ($t47 === 3) { goto B226; } elseif ($t47 === 4) { goto B226; } elseif ($t47 === 5) { goto B225; } elseif ($t47 === 6) { goto B228; } elseif ($t47 === 7) { goto B227; } else { goto B226; }
B228:
$l13 = ($l29 + 1) & 0xFFFFFFFF;
if (((($l13 >= 0x80000000 ? $l13 - 0x100000000 : $l13) < ($l29 >= 0x80000000 ? $l29 - 0x100000000 : $l29)))) { goto B110; }
$l11 = 0;
$l29 = $l13;
goto B225;
B227:
$l11 = 0;
$l29 = ($l29 + 4294967295) & 0xFFFFFFFF;
if (($l29)) { goto B225; }
$l14 = $l28;
goto B186;
B226:
$l11 = 0;
B225:
$l28 = (\is_int($v64 = $l28 + 1) ? $v64 : namespace\__add64($l28, 1));
continue 1;
B190:
break;
}
if (($l29)) { goto B185; }
B186:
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
$l33 = ($l11) ? (($l12 + 816) & 0xFFFFFFFF) : $l13;
$l34 = 0;
$l35 = 0;
$l11 = 0;
goto B184;
B185:
$l13 = 0;
if ((((namespace\__loadI64($l12 + 856)) === 0))) { goto B29; }
namespace\f85((namespace\__loadI6432U($l12 + 840)));
goto B29;
B184:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l30 = $l11;
$l13 = ($l33 + (($l34 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l31 = $l34;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l29 = (int)(!(($l31 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN)));
if (($l29)) { goto B285; }
$l11 = (namespace\__loadI328U($l13));
$l27 = $l30 & 255;
if ((($l27 === 0))) { goto B291; }
$l32 = (\is_int($v64 = $l31 + 1) ? $v64 : namespace\__add64($l31, 1));
if ((($l11 !== 92))) { goto B303; }
$l13 = ($l13 + 2) & 0xFFFFFFFF;
$l31 = (\is_int($v64 = $l31 + 2) ? $v64 : namespace\__add64($l31, 2));
if (((($l32 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN)))) { continue 1; }
B303:
break;
}
$l11 = (($l11 === $l27)) ? 0 : $l30;
$l34 = $l32;
continue 1;
B291:
$t63 = ($l11 + 4294967262) & 0xFFFFFFFF;
if ($t63 === 0) { goto B318; } elseif ($t63 === 1) { goto B319; } elseif ($t63 === 2) { goto B319; } elseif ($t63 === 3) { goto B319; } elseif ($t63 === 4) { goto B319; } elseif ($t63 === 5) { goto B318; } elseif ($t63 === 6) { goto B321; } elseif ($t63 === 7) { goto B320; } else { goto B319; }
B321:
$l13 = ($l35 + 1) & 0xFFFFFFFF;
if (((($l13 >= 0x80000000 ? $l13 - 0x100000000 : $l13) < ($l35 >= 0x80000000 ? $l35 - 0x100000000 : $l35)))) { goto B109; }
$l11 = 0;
$l35 = $l13;
goto B318;
B320:
$l11 = 0;
$l35 = ($l35 - ((int)((($l35 >= 0x80000000 ? $l35 - 0x100000000 : $l35) > namespace\__s32(0))))) & 0xFFFFFFFF;
goto B318;
B319:
$l13 = (int)(($l11 !== 44));
$l11 = 0;
if (($l13)) { goto B318; }
if ((($l35 === 0))) { goto B317; }
B318:
$l34 = (\is_int($v64 = $l34 + 1) ? $v64 : namespace\__add64($l34, 1));
continue 1;
B317:
break;
}
namespace\f67(($l12 + 104) & 0xFFFFFFFF, ($l12 + 816) & 0xFFFFFFFF, 0, $l34);
namespace\__storeI64($l12 + 424, (namespace\__loadI64($l12 + 120)));
namespace\__storeI64($l12 + 416, (namespace\__loadI64($l12 + 112)));
namespace\__storeI64($l12 + 408, (namespace\__loadI64($l12 + 104)));
namespace\f65(($l12 + 80) & 0xFFFFFFFF, ($l12 + 408) & 0xFFFFFFFF);
$l32 = (namespace\__loadI64($l12 + 96));
$l36 = (namespace\__loadI64($l12 + 88));
$l13 = (namespace\__loadI32($l12 + 84));
$l11 = (namespace\__loadI32($l12 + 80));
if ((((namespace\__loadI64($l12 + 424)) < 1))) { goto B284; }
namespace\f64(($l12 + 408) & 0xFFFFFFFF);
goto B284;
B285:
namespace\f65(($l12 + 128) & 0xFFFFFFFF, ($l12 + 816) & 0xFFFFFFFF);
$l34 = 0;
$l32 = (namespace\__loadI64($l12 + 144));
$l36 = (namespace\__loadI64($l12 + 136));
$l13 = (namespace\__loadI32($l12 + 132));
$l11 = (namespace\__loadI32($l12 + 128));
B284:
namespace\__storeI32($l12 + 792, $l11);
namespace\__storeI32($l12 + 796, $l13);
namespace\__storeI64($l12 + 800, $l36);
namespace\__storeI64($l12 + 808, $l32);
if ((!(($l31 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN)))) { goto B387; }
$l31 = (namespace\__loadI64($l12 + 832));
$t82 = namespace\__loadI64($l12 + 824);
namespace\f67(($l12 + 56) & 0xFFFFFFFF, ($l12 + 816) & 0xFFFFFFFF, (\is_int($v64 = $l34 + 1) ? $v64 : namespace\__add64($l34, 1)), (($l31 < -6917529027641081856)) ? (((($l31 >> 56) & 255)) & 31) : $t82);
$l31 = (namespace\__loadI64($l12 + 72));
$l28 = (namespace\__loadI64($l12 + 64));
$l13 = (namespace\__loadI32($l12 + 60));
$l11 = (namespace\__loadI32($l12 + 56));
if ((((namespace\__loadI64($l12 + 832)) < 1))) { goto B402; }
namespace\f64(($l12 + 816) & 0xFFFFFFFF);
B402:
namespace\__storeI64($l12 + 400, $l31);
namespace\__storeI64($l12 + 392, $l28);
namespace\__storeI32($l12 + 388, $l13);
namespace\__storeI32($l12 + 384, $l11);
namespace\f65(($l12 + 32) & 0xFFFFFFFF, ($l12 + 384) & 0xFFFFFFFF);
$l31 = (namespace\__loadI64($l12 + 48));
$l28 = (namespace\__loadI64($l12 + 40));
$l13 = (namespace\__loadI32($l12 + 36));
$l11 = (namespace\__loadI32($l12 + 32));
if ((((namespace\__loadI64($l12 + 400)) < 1))) { goto B385; }
$l30 = ($l12 + 384) & 0xFFFFFFFF;
goto B386;
B387:
$l28 = 0;
$l13 = 0;
$l11 = 1098060;
if ((((namespace\__loadI64($l12 + 832)) >= 1))) { goto B430; }
$l31 = 0;
goto B385;
B430:
$l30 = ($l12 + 816) & 0xFFFFFFFF;
$l31 = 0;
B386:
namespace\f64($l30);
B385:
namespace\__storeI64($l12 + 784, $l31);
namespace\__storeI64($l12 + 776, $l28);
namespace\__storeI32($l12 + 772, $l13);
namespace\__storeI32($l12 + 768, $l11);
$l13 = (namespace\__loadI32($l10 + 8));
if ((($l13 > 1023))) { goto B447; }
$l11 = (namespace\__loadI32($l7 + 272));
if ((($l11 < 65536))) { goto B446; }
B447:
if ((($l31 < 1))) { goto B457; }
namespace\f64(($l12 + 768) & 0xFFFFFFFF);
B457:
if ((($l32 < 1))) { goto B462; }
namespace\f64(($l12 + 792) & 0xFFFFFFFF);
B462:
if ((((namespace\__loadI64($l12 + 856)) === 0))) { goto B467; }
namespace\f85((namespace\__loadI6432U($l12 + 840)));
B467:
namespace\__storeI328($l10 + 12, 1);
$l13 = 0;
goto B29;
B446:
namespace\__storeI32($l7 + 272, ($l11 + 1) & 0xFFFFFFFF);
namespace\__storeI32($l10 + 8, ($l13 + 1) & 0xFFFFFFFF);
namespace\__storeI64($l12 + 360, (namespace\__loadI64($l12 + 792)));
namespace\__storeI64($l12 + 368, (namespace\__loadI64($l12 + 800)));
$l31 = (namespace\__loadI64($l12 + 808));
namespace\__storeI64($l12 + 376, $l31);
if ((($l31 > 0))) { goto B488; }
if ((($l31 !== -5764607523034234880))) { goto B487; }
B488:
namespace\f73(($l12 + 360) & 0xFFFFFFFF);
$l31 = (namespace\__loadI64($l12 + 376));
B487:
$l13 = (F1611::run($l26, $l25, ($l12 + 360) & 0xFFFFFFFF));
if ((($l31 < 1))) { goto B500; }
namespace\f64(($l12 + 360) & 0xFFFFFFFF);
B500:
if (((($l13 & 1) === 0))) { goto B505; }
if ((((namespace\__loadI64($l12 + 784)) < 1))) { goto B508; }
namespace\f64(($l12 + 768) & 0xFFFFFFFF);
B508:
if ((((namespace\__loadI64($l12 + 856)) === 0))) { goto B514; }
namespace\f85((namespace\__loadI6432U($l12 + 840)));
B514:
namespace\__storeI64($l15 + 16, (namespace\__loadI64($l12 + 808)));
namespace\__storeI64($l15 + 8, (namespace\__loadI64($l12 + 800)));
namespace\__storeI64($l15, (namespace\__loadI64($l12 + 792)));
$l14 = (namespace\__loadI64($l12 + 352));
if ((($l14 > 0))) { goto B528; }
if ((($l14 !== -5764607523034234880))) { goto B527; }
B528:
namespace\f73($l15);
B527:
if ((($l32 < 1))) { goto B538; }
namespace\f64(($l12 + 792) & 0xFFFFFFFF);
B538:
namespace\__storeI328($l12 + 328, 1);
if ((((namespace\__loadI328U($l9)) !== 1))) { goto B544; }
F1030::run($l9);
B544:
namespace\__storeI64($l9 + 24, (namespace\__loadI64($l12 + 352)));
namespace\__storeI64($l9 + 16, (namespace\__loadI64($l12 + 344)));
namespace\__storeI64($l9 + 8, (namespace\__loadI64($l12 + 336)));
namespace\__storeI64($l9, (namespace\__loadI64($l12 + 328)));
$l13 = 0;
goto B29;
B505:
if ((($l6 !== 4294967295))) { goto B562; }
F1820::run(($l12 + 680) & 0xFFFFFFFF, $l2, $l3, ($l12 + 792) & 0xFFFFFFFF);
goto B561;
B562:
F1821::run(($l12 + 680) & 0xFFFFFFFF, $l4, $l5, $l6, $l7, ($l12 + 792) & 0xFFFFFFFF);
B561:
namespace\__storeI328($l12 + 736, 0);
if ((((namespace\__loadI328U($l12 + 680)) === 0))) { goto B571; }
namespace\__storeI64($l12 + 728, (namespace\__loadI64($l22 + 16)));
namespace\__storeI64($l12 + 720, (namespace\__loadI64($l22 + 8)));
namespace\__storeI64($l12 + 712, (namespace\__loadI64($l22)));
namespace\__storeI64($l12 + 304, (namespace\__loadI64($l8)));
namespace\__storeI64($l12 + 312, (namespace\__loadI64($l8 + 8)));
namespace\__storeI64($l12 + 320, (namespace\__loadI64($l8 + 16)));
F997::run(($l12 + 304) & 0xFFFFFFFF);
namespace\__storeI64($l12 + 672, (namespace\__loadI64($l12 + 320)));
namespace\__storeI64($l12 + 664, (namespace\__loadI64($l12 + 312)));
namespace\__storeI64($l12 + 656, (namespace\__loadI64($l12 + 304)));
$l31 = (namespace\__loadI64($l12 + 808));
namespace\__storeI64($l12 + 296, $l31);
namespace\__storeI64($l12 + 280, (namespace\__loadI64($l12 + 792)));
namespace\__storeI64($l12 + 288, (namespace\__loadI64($l12 + 800)));
if ((($l31 > 0))) { goto B108; }
if ((($l31 === -5764607523034234880))) { goto B108; }
goto B107;
B571:
if ((($l32 < 1))) { goto B106; }
namespace\f64(($l12 + 792) & 0xFFFFFFFF);
goto B106;
B147:
$l14 = (namespace\__loadI64($l10));
if ((((65535 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B613; }
$l31 = (namespace\__loadI64($l7 + 256));
if (((($l31 ^ \PHP_INT_MIN) < (4194304 ^ \PHP_INT_MIN)))) { goto B612; }
B613:
if ((((namespace\__loadI64($l12 + 856)) === 0))) { goto B623; }
namespace\f85((namespace\__loadI6432U($l12 + 840)));
B623:
namespace\__storeI328($l10 + 12, 1);
$l13 = 0;
goto B29;
B612:
namespace\__storeI64($l7 + 256, (\is_int($v64 = $l31 + 1) ? $v64 : namespace\__add64($l31, 1)));
namespace\__storeI64($l10, (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1)));
$t158 = namespace\__loadI328U($l30);
namespace\f99(($l12 + 840) & 0xFFFFFFFF, $t158);
$l28 = (\is_int($v64 = $l28 + 1) ? $v64 : namespace\__add64($l28, 1));
goto B91;
B112:
$l30 = (namespace\__loadI32($l12 + 840));
$l14 = (namespace\__loadI64($l12 + 848));
F682::run(($l12 + 200) & 0xFFFFFFFF, (($l14 === 0)) ? 1299392 : $l30, $l14);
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
B111:
namespace\f99(($l12 + 840) & 0xFFFFFFFF, $l11);
$l28 = (\is_int($v64 = $l28 + 1) ? $v64 : namespace\__add64($l28, 1));
$l27 = $l11;
continue 1;
B110:
namespace\f45(1745679537, 250);
namespace\__trap();
B109:
namespace\f45(1745679537, 364);
namespace\__trap();
B108:
namespace\f73(($l12 + 280) & 0xFFFFFFFF);
B107:
$l13 = (namespace\f74(($l12 + 656) & 0xFFFFFFFF, 24, 3491359075));
namespace\__storeI64($l13 + 16, (namespace\__loadI64($l12 + 296)));
namespace\__storeI64($l13 + 8, (namespace\__loadI64($l12 + 288)));
namespace\__storeI64($l13, (namespace\__loadI64($l12 + 280)));
F1824::run(($l12 + 248) & 0xFFFFFFFF, ($l12 + 712) & 0xFFFFFFFF, $l2, $l3, $l4, $l5, $l6, $l7, ($l12 + 656) & 0xFFFFFFFF, ($l12 + 736) & 0xFFFFFFFF, $l10, $l17);
$t171 = namespace\__loadI32($l12 + 656);
$t172 = namespace\__loadI64($l12 + 664);
$t173 = namespace\__loadI64($l12 + 672);
namespace\f325($t171, $t172, $t173);
namespace\__storeI64($l12 + 648, (namespace\__loadI64($l12 + 272)));
namespace\__storeI64($l12 + 640, (namespace\__loadI64($l12 + 264)));
namespace\__storeI64($l12 + 632, (namespace\__loadI64($l12 + 256)));
namespace\__storeI64($l12 + 624, (namespace\__loadI64($l12 + 248)));
if ((($l6 === 4294967295))) { goto B104; }
$l13 = (F1398::run(($l12 + 712) & 0xFFFFFFFF));
if ((((namespace\__loadI64($l12 + 728)) < 1))) { goto B702; }
namespace\f64(($l12 + 712) & 0xFFFFFFFF);
B702:
if (((($l13 & 1) === 0))) { goto B105; }
if ((((namespace\__loadI328U($l12 + 624)) === 0))) { goto B102; }
F1826::run(($l12 + 8) & 0xFFFFFFFF, $l4, $l5, $l6, $l7, ($l12 + 792) & 0xFFFFFFFF, $l24);
$l31 = (namespace\__loadI64($l12 + 24));
$l28 = (namespace\__loadI64($l12 + 16));
$l11 = (namespace\__loadI32($l12 + 12));
$l13 = (namespace\__loadI32($l12 + 8));
if ((((namespace\__loadI328U($l12 + 624)) !== 1))) { goto B722; }
F1030::run(($l12 + 624) & 0xFFFFFFFF);
B722:
if ((($l32 < 1))) { goto B728; }
namespace\f64(($l12 + 792) & 0xFFFFFFFF);
B728:
namespace\__storeI32($l12 + 604, $l11);
namespace\__storeI32($l12 + 600, $l13);
namespace\__storeI64($l12 + 616, $l31);
namespace\__storeI64($l12 + 608, $l28);
$l11 = (int)(($l31 < -6917529027641081856));
if ((((($l11) ? (((($l31 >> 56) & 255)) & 31) : $l28) !== 19))) { goto B103; }
if (((namespace\f21(($l11) ? (($l12 + 600) & 0xFFFFFFFF) : $l13, 1060924, 19)))) { goto B103; }
if ((($l31 < 1))) { goto B106; }
namespace\f64(($l12 + 600) & 0xFFFFFFFF);
B106:
$l11 = 0;
namespace\__storeI328($l12 + 568, 0);
goto B99;
B105:
if ((($l32 < 1))) { goto B100; }
goto B101;
B104:
if ((((namespace\__loadI64($l12 + 728)) < 1))) { goto B755; }
namespace\f64(($l12 + 712) & 0xFFFFFFFF);
B755:
if ((($l32 >= 1))) { goto B101; }
goto B100;
B103:
namespace\__storeI64($l23, (namespace\__loadI64($l12 + 600)));
namespace\__storeI64($l23 + 8, (namespace\__loadI64($l12 + 608)));
namespace\__storeI64($l23 + 16, (namespace\__loadI64($l12 + 616)));
namespace\__storeI328($l12 + 568, 1);
if (((namespace\__loadI328U($l10 + 12)))) { goto B98; }
$l13 = (namespace\__loadI328U($l12 + 736));
goto B95;
B102:
if ((($l32 < 1))) { goto B100; }
B101:
namespace\f64(($l12 + 792) & 0xFFFFFFFF);
B100:
namespace\__storeI64($l12 + 592, (namespace\__loadI64($l12 + 648)));
namespace\__storeI64($l12 + 584, (namespace\__loadI64($l12 + 640)));
namespace\__storeI64($l12 + 576, (namespace\__loadI64($l12 + 632)));
$l31 = (namespace\__loadI64($l12 + 624));
namespace\__storeI64($l12 + 568, $l31);
$l11 = ($l31 & 0xFFFFFFFF);
B99:
if ((((namespace\__loadI328U($l10 + 12)) === 0))) { goto B96; }
if (((($l11 & 255) !== 1))) { goto B97; }
B98:
F1030::run(($l12 + 568) & 0xFFFFFFFF);
B97:
if ((((namespace\__loadI328U($l12 + 736)) !== 1))) { goto B803; }
F1030::run(($l12 + 736) & 0xFFFFFFFF);
B803:
if ((((namespace\__loadI64($l12 + 784)) < 1))) { goto B809; }
namespace\f64(($l12 + 768) & 0xFFFFFFFF);
B809:
$l13 = 0;
if ((((namespace\__loadI64($l12 + 856)) === 0))) { goto B29; }
namespace\f85((namespace\__loadI6432U($l12 + 840)));
goto B29;
B96:
$l13 = (namespace\__loadI328U($l12 + 736));
if (((($l11 & 255) === 0))) { goto B94; }
B95:
if (((($l13 & 255) !== 1))) { goto B828; }
F1030::run(($l12 + 736) & 0xFFFFFFFF);
B828:
if ((((namespace\__loadI64($l12 + 784)) < 1))) { goto B833; }
namespace\f64(($l12 + 768) & 0xFFFFFFFF);
B833:
$l28 = (namespace\__loadI64($l23 + 16));
namespace\__storeI64($l12 + 560, $l28);
$l31 = (namespace\__loadI64($l23 + 8));
namespace\__storeI64($l12 + 552, $l31);
namespace\__storeI64($l12 + 544, (namespace\__loadI64($l23)));
$l13 = (int)(($l28 < -6917529027641081856));
$l31 = ($l13) ? (((($l28 >> 56) & 255)) & 31) : $l31;
if ((((65536 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN)))) { goto B848; }
$l32 = (namespace\__loadI64($l10));
if ((namespace\__ltu64(((\is_int($v64 = 65536 - $l31) ? $v64 : namespace\__sub64(65536, $l31))), $l32))) { goto B848; }
$l34 = (namespace\__loadI64($l7 + 256));
if ((!namespace\__ltu64(((\is_int($v64 = 4194304 - $l31) ? $v64 : namespace\__sub64(4194304, $l31))), $l34))) { goto B847; }
B848:
if ((($l28 < 1))) { goto B862; }
namespace\f64(($l12 + 544) & 0xFFFFFFFF);
B862:
if ((((namespace\__loadI64($l12 + 856)) === 0))) { goto B867; }
namespace\f85((namespace\__loadI6432U($l12 + 840)));
B867:
namespace\__storeI328($l10 + 12, 1);
$l13 = 0;
goto B29;
B847:
namespace\__storeI64($l7 + 256, (\is_int($v64 = $l34 + $l31) ? $v64 : namespace\__add64($l34, $l31)));
namespace\__storeI64($l10, (\is_int($v64 = $l32 + $l31) ? $v64 : namespace\__add64($l32, $l31)));
$t238 = namespace\__loadI32($l12 + 544);
namespace\f98(($l12 + 840) & 0xFFFFFFFF, ($l13) ? (($l12 + 544) & 0xFFFFFFFF) : $t238, $l31);
if ((((namespace\__loadI64($l12 + 560)) < 1))) { goto B92; }
$l13 = ($l12 + 544) & 0xFFFFFFFF;
goto B93;
B94:
if (((($l13 & 255) === 0))) { goto B888; }
namespace\__storeI64($l12 + 224, (namespace\__loadI64($l21)));
namespace\__storeI64($l12 + 232, (namespace\__loadI64($l21 + 8)));
$l31 = (namespace\__loadI64($l21 + 16));
namespace\__storeI64($l12 + 240, $l31);
$l28 = (namespace\__loadI64($l12 + 760));
if ((($l31 > 0))) { goto B901; }
if ((($l31 !== -5764607523034234880))) { goto B900; }
B901:
namespace\f73(($l12 + 224) & 0xFFFFFFFF);
$l31 = (namespace\__loadI64($l12 + 240));
B900:
$l13 = (F1611::run($l26, $l25, ($l12 + 224) & 0xFFFFFFFF));
if ((($l31 < 1))) { goto B913; }
namespace\f64(($l12 + 224) & 0xFFFFFFFF);
B913:
if (((($l13 & 1) === 0))) { goto B918; }
if ((((namespace\__loadI64($l12 + 784)) < 1))) { goto B921; }
namespace\f64(($l12 + 768) & 0xFFFFFFFF);
B921:
if ((((namespace\__loadI64($l12 + 856)) === 0))) { goto B927; }
namespace\f85((namespace\__loadI6432U($l12 + 840)));
B927:
namespace\__storeI64($l12 + 271, (namespace\__loadI64($l21 + 16)));
namespace\__storeI64($l12 + 263, (namespace\__loadI64($l21 + 8)));
namespace\__storeI64($l12 + 255, (namespace\__loadI64($l21)));
if ((((namespace\__loadI328U($l9)) !== 1))) { goto B940; }
F1030::run($l9);
B940:
namespace\__storeI328($l9, 1);
namespace\__storeI64($l9 + 1, (namespace\__loadI64($l12 + 248)));
namespace\__storeI64($l9 + 9, (namespace\__loadI64($l12 + 256)));
namespace\__storeI64($l9 + 17, (namespace\__loadI64($l12 + 264)));
namespace\__storeI64($l9 + 24, (namespace\__loadI64($l12 + 271)));
$l13 = 0;
goto B29;
B918:
if ((($l28 < 1))) { goto B888; }
namespace\f64($l21);
B888:
if (($l29)) { goto B964; }
namespace\__storeI328($l12 + 512, 0);
F1824::run(($l12 + 456) & 0xFFFFFFFF, ($l12 + 768) & 0xFFFFFFFF, $l2, $l3, $l4, $l5, $l6, $l7, $l8, ($l12 + 512) & 0xFFFFFFFF, $l10, $l17);
if ((((namespace\__loadI64($l12 + 784)) < 1))) { goto B969; }
namespace\f64(($l12 + 768) & 0xFFFFFFFF);
B969:
if ((((namespace\__loadI328U($l12 + 456)) === 0))) { goto B963; }
if ((((namespace\__loadI328U($l12 + 512)) !== 1))) { goto B978; }
F1030::run(($l12 + 512) & 0xFFFFFFFF);
B978:
$l28 = (namespace\__loadI64($l20 + 16));
namespace\__storeI64($l12 + 504, $l28);
$l31 = (namespace\__loadI64($l20 + 8));
namespace\__storeI64($l12 + 496, $l31);
namespace\__storeI64($l12 + 488, (namespace\__loadI64($l20)));
$l13 = (int)(($l28 < -6917529027641081856));
$l31 = ($l13) ? (((($l28 >> 56) & 255)) & 31) : $l31;
if ((((65536 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN)))) { goto B992; }
$l32 = (namespace\__loadI64($l10));
if ((namespace\__ltu64(((\is_int($v64 = 65536 - $l31) ? $v64 : namespace\__sub64(65536, $l31))), $l32))) { goto B992; }
$l34 = (namespace\__loadI64($l7 + 256));
if ((!namespace\__ltu64(((\is_int($v64 = 4194304 - $l31) ? $v64 : namespace\__sub64(4194304, $l31))), $l34))) { goto B962; }
B992:
if ((($l28 < 1))) { goto B1006; }
namespace\f64(($l12 + 488) & 0xFFFFFFFF);
B1006:
if ((((namespace\__loadI64($l12 + 856)) === 0))) { goto B1011; }
namespace\f85((namespace\__loadI6432U($l12 + 840)));
B1011:
namespace\__storeI328($l10 + 12, 1);
$l13 = 0;
goto B29;
B964:
if ((((namespace\__loadI64($l12 + 784)) < 1))) { goto B1022; }
namespace\f64(($l12 + 768) & 0xFFFFFFFF);
B1022:
$l13 = 0;
if ((((namespace\__loadI64($l12 + 856)) === 0))) { goto B29; }
namespace\f85((namespace\__loadI6432U($l12 + 840)));
goto B29;
B963:
if ((((namespace\__loadI64($l12 + 856)) === 0))) { goto B1036; }
namespace\f85((namespace\__loadI6432U($l12 + 840)));
B1036:
$l13 = 0;
if ((((namespace\__loadI328U($l12 + 512)) === 0))) { goto B29; }
namespace\__storeI64($l12 + 271, (namespace\__loadI64($l12 + 536)));
namespace\__storeI64($l12 + 263, (namespace\__loadI64($l12 + 528)));
namespace\__storeI64($l12 + 255, (namespace\__loadI64($l12 + 520)));
if ((((namespace\__loadI328U($l9)) !== 1))) { goto B1053; }
F1030::run($l9);
B1053:
namespace\__storeI328($l9, 1);
namespace\__storeI64($l9 + 1, (namespace\__loadI64($l12 + 248)));
namespace\__storeI64($l9 + 9, (namespace\__loadI64($l12 + 256)));
namespace\__storeI64($l9 + 17, (namespace\__loadI64($l12 + 264)));
namespace\__storeI64($l9 + 24, (namespace\__loadI64($l12 + 271)));
goto B29;
B962:
namespace\__storeI64($l7 + 256, (\is_int($v64 = $l34 + $l31) ? $v64 : namespace\__add64($l34, $l31)));
namespace\__storeI64($l10, (\is_int($v64 = $l32 + $l31) ? $v64 : namespace\__add64($l32, $l31)));
$t305 = namespace\__loadI32($l12 + 488);
namespace\f98(($l12 + 840) & 0xFFFFFFFF, ($l13) ? (($l12 + 488) & 0xFFFFFFFF) : $t305, $l31);
if ((((namespace\__loadI64($l12 + 504)) < 1))) { goto B92; }
$l13 = ($l12 + 488) & 0xFFFFFFFF;
B93:
namespace\f64($l13);
B92:
$l28 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
if ((($l28 !== 0))) { goto B91; }
namespace\f45(1745679537, 705);
namespace\__trap();
B91:
$l27 = 0;
continue 1;
}
B29:
namespace\__storeI328($l0, $l13);
$__bloodpdfEngineG0 = ($l12 + 864) & 0xFFFFFFFF;
}
}
