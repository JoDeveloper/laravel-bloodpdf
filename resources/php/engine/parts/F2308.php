<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2308 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l11 = ($__bloodpdfEngineG0 - 960) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
namespace\__fill($__bloodpdfEngineM, ($l11 + 696) & 0xFFFFFFFF, 0, 48);
if ((($l7 > 64))) { goto B26; }
if ((!(((namespace\__loadI64($l9 + 8)) ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B26; }
if (((namespace\f343($l1, 1233600)) & 1)) { goto B32; }
F985::run(($l11 + 888) & 0xFFFFFFFF, $l1);
$t5 = namespace\__loadI32($l0);
$l12 = (namespace\__loadI64($l0 + 8));
$t7 = namespace\__loadI32($l4);
$l13 = (namespace\__loadI64($l4 + 8));
F2322::run((($l12 === 0)) ? 1299072 : $t5, $l12, ($l11 + 888) & 0xFFFFFFFF, $l2, $l3, (($l13 === 0)) ? 1299072 : $t7, $l13, $l9, $l10);
$t9 = namespace\__loadI32($l11 + 888);
$t10 = namespace\__loadI64($l11 + 896);
$t11 = namespace\__loadI64($l11 + 904);
F252::run($t9, $t10, $t11);
goto B26;
B32:
$l14 = (namespace\__loadI32($l0));
$l15 = ($l14 + 4294967272) & 0xFFFFFFFF;
$l16 = (namespace\__loadI64($l0 + 8));
$l12 = -1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : namespace\__add64($l12, 1));
if ((($l16 === $l12))) { goto B58; }
$l15 = ($l15 + 24) & 0xFFFFFFFF;
if (((((namespace\f343($l15, 1233624)) & 1) === 0))) { continue 1; }
goto B57;
}
B58:
if (((($l16 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B57; }
namespace\__zero24($l11 + 936);
namespace\f98(($l11 + 936) & 0xFFFFFFFF, 1090200, 4);
$l15 = $l14;
$l12 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l16 === $l12))) { goto B82; }
$t19 = namespace\__loadI64($l11 + 944);
$l17 = (int)(($l12 === 0));
$l13 = namespace\__add64($t19, (($l17) ? 0 : 2));
$l18 = (namespace\__loadI64((($l15 + 16) & 0xFFFFFFFF)));
$t21 = namespace\__loadI64((($l15 + 8) & 0xFFFFFFFF));
$l19 = (int)(($l18 < -6917529027641081856));
$l20 = ($l19) ? (((($l18 >> 56) & 255)) & 31) : $t21;
$l18 = (\is_int($v64 = $l13 + $l20) ? $v64 : namespace\__add64($l13, $l20));
if (((($l18 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B81; }
$l13 = (\is_int($v64 = $l18 + 1) ? $v64 : namespace\__add64($l18, 1));
if ((($l13 === 0))) { goto B80; }
if (((($l13 ^ \PHP_INT_MIN) < (4097 ^ \PHP_INT_MIN)))) { goto B101; }
if ((((namespace\__loadI64($l11 + 952)) === 0))) { goto B57; }
$l13 = 0;
$l15 = 0;
$l17 = 1097744;
$l19 = (namespace\__loadI32($l11 + 936));
$l12 = 0;
goto B79;
B101:
if (($l17)) { goto B115; }
namespace\f98(($l11 + 936) & 0xFFFFFFFF, 1094300, 2);
B115:
$t29 = namespace\__loadI32($l15);
namespace\f98(($l11 + 936) & 0xFFFFFFFF, ($l19) ? $l15 : $t29, $l20);
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : namespace\__add64($l12, 1));
$l15 = ($l15 + 24) & 0xFFFFFFFF;
continue 1;
}
B82:
namespace\f99(($l11 + 936) & 0xFFFFFFFF, 41);
$l19 = (namespace\__loadI32($l11 + 936));
$l12 = (namespace\__loadI64($l11 + 944));
F698::run(($l11 + 288) & 0xFFFFFFFF, (($l12 === 0)) ? 1299072 : $l19, $l12);
$l13 = (namespace\__loadI64($l11 + 304));
$l12 = (namespace\__loadI64($l11 + 296));
$l15 = (namespace\__loadI32($l11 + 292));
$l17 = (namespace\__loadI32($l11 + 288));
if ((((namespace\__loadI64($l11 + 952)) !== 0))) { goto B79; }
goto B56;
B81:
namespace\f45(1958911641, 44);
namespace\__trap();
B80:
namespace\f45(1958911641, 43);
namespace\__trap();
B79:
namespace\f85($l19);
goto B56;
B57:
$l12 = 0;
$l15 = 0;
$l17 = 1097744;
$l13 = 0;
B56:
namespace\__storeI64($l11 + 880, $l13);
namespace\__storeI64($l11 + 872, $l12);
namespace\__storeI32($l11 + 868, $l15);
namespace\__storeI32($l11 + 864, $l17);
namespace\__storeI64($l11 + 840, 0);
namespace\__storeI64($l11 + 848, 0);
namespace\__storeI64($l11 + 856, 0);
$l21 = (($l16 === 0)) ? 1299072 : $l14;
$l12 = (namespace\__loadI64($l1 + 16));
$t39 = namespace\__loadI64($l1 + 8);
$l15 = (int)(($l12 < -6917529027641081856));
$l18 = ($l15) ? (((($l12 >> 56) & 255)) & 31) : $t39;
$t40 = namespace\__loadI32($l1);
$l22 = ($l15) ? $l1 : $t40;
$l23 = ($l7 + 1) & 0xFFFFFFFF;
$l24 = ($l11 + 628) & 0xFFFFFFFF;
$l25 = (($l11 + 600) & 0xFFFFFFFF) | 4;
$l26 = ((($l11 + 336) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l27 = ((($l11 + 696) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l20 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l20 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B191; }
$l15 = ($l22 + (($l20 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l13 = $l20;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l18 === $l13))) { goto B197; }
$l7 = (namespace\__loadI328U($l15));
if ((((int)(($l7 < 33))) & (((namespace\__shru64(4294981120, $l7)) & 0xFFFFFFFF)))) { goto B202; }
if ((($l7 === 59))) { goto B202; }
$l19 = 0;
$l20 = $l13;
goto B196;
B202:
$l15 = ($l15 + 1) & 0xFFFFFFFF;
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
continue 1;
}
B197:
if ((((namespace\__loadI64($l11 + 880)) >= 1))) { goto B190; }
goto B189;
B196:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l28 = $l20;
$l15 = ($l22 + (($l28 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l17 = $l19 & 255;
$l12 = $l28;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l12 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B232; }
$l20 = $l12;
goto B184;
B232:
$l7 = (namespace\__loadI328U($l15));
if ((($l17 === 0))) { goto B229; }
$l20 = (\is_int($v64 = $l12 + 1) ? $v64 : namespace\__add64($l12, 1));
if ((($l7 !== 92))) { goto B243; }
if ((!(($l20 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B243; }
$l15 = ($l15 + 2) & 0xFFFFFFFF;
$l12 = (\is_int($v64 = $l12 + 2) ? $v64 : namespace\__add64($l12, 2));
continue 1;
B243:
break;
}
$l19 = (($l7 === $l17)) ? 0 : $l19;
continue 1;
B229:
$l20 = (\is_int($v64 = $l28 + 1) ? $v64 : namespace\__add64($l28, 1));
if ((($l7 !== 92))) { goto B260; }
if ((!(($l20 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B260; }
$l20 = (\is_int($v64 = $l28 + 2) ? $v64 : namespace\__add64($l28, 2));
goto B259;
B260:
$l19 = $l7;
if ((($l7 === 34))) { continue 1; }
$l19 = $l7;
if ((($l7 === 39))) { continue 1; }
if ((($l7 === 59))) { goto B184; }
if ((($l7 === 123))) { goto B258; }
B259:
$l19 = 0;
continue 1;
B258:
break;
}
$l12 = (namespace\__loadI64($l11 + 848));
if ((($l12 === 0))) { goto B284; }
$l7 = (namespace\__loadI32($l11 + 840));
F698::run(($l11 + 240) & 0xFFFFFFFF, $l7, $l12);
$l12 = (namespace\__loadI64($l11 + 256));
namespace\__storeI64($l11 + 472, $l12);
namespace\__storeI64($l11 + 464, (namespace\__loadI64($l11 + 248)));
namespace\__storeI64($l11 + 456, (namespace\__loadI64($l11 + 240)));
F985::run(($l11 + 384) & 0xFFFFFFFF, ($l11 + 456) & 0xFFFFFFFF);
if ((($l12 < 1))) { goto B300; }
namespace\f64(($l11 + 456) & 0xFFFFFFFF);
B300:
$l12 = (namespace\__loadI64($l11 + 400));
$l29 = (namespace\__loadI64($l11 + 392));
$l15 = (namespace\__loadI32($l11 + 384));
$t69 = namespace\__loadI32($l4);
$l30 = (namespace\__loadI64($l4 + 8));
F2322::run($l21, $l16, ($l11 + 384) & 0xFFFFFFFF, $l2, $l3, (($l30 === 0)) ? 1299072 : $t69, $l30, $l9, $l10);
F252::run($l15, $l29, $l12);
if ((((namespace\__loadI64($l11 + 856)) === 0))) { goto B316; }
namespace\f85($l7);
B316:
namespace\__zero24($l11 + 840);
B284:
namespace\f67(($l11 + 216) & 0xFFFFFFFF, $l1, $l13, $l28);
namespace\__storeI64($l11 + 448, (namespace\__loadI64($l11 + 232)));
namespace\__storeI64($l11 + 440, (namespace\__loadI64($l11 + 224)));
namespace\__storeI64($l11 + 432, (namespace\__loadI64($l11 + 216)));
namespace\f65(($l11 + 192) & 0xFFFFFFFF, ($l11 + 432) & 0xFFFFFFFF);
$l12 = (namespace\__loadI64($l11 + 208));
$l13 = (namespace\__loadI64($l11 + 200));
$l15 = (namespace\__loadI32($l11 + 196));
$l7 = (namespace\__loadI32($l11 + 192));
if ((((namespace\__loadI64($l11 + 448)) < 1))) { goto B342; }
namespace\f64(($l11 + 432) & 0xFFFFFFFF);
B342:
namespace\__storeI64($l11 + 832, $l12);
namespace\__storeI64($l11 + 824, $l13);
namespace\__storeI32($l11 + 820, $l15);
namespace\__storeI32($l11 + 816, $l7);
$l12 = (F1756::run($l1, $l28));
namespace\f67(($l11 + 168) & 0xFFFFFFFF, $l1, $l20, $l12);
$l13 = (namespace\__loadI64($l11 + 184));
namespace\__storeI64($l11 + 808, $l13);
namespace\__storeI64($l11 + 800, (namespace\__loadI64($l11 + 176)));
namespace\__storeI64($l11 + 792, (namespace\__loadI64($l11 + 168)));
$l20 = ((($l12 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN))) ? ((\is_int($v64 = $l12 + 1) ? $v64 : namespace\__add64($l12, 1))) : $l18;
if (((((namespace\f66(($l11 + 816) & 0xFFFFFFFF, 1233576)) & 1) === 0))) { goto B363; }
$l12 = (namespace\__loadI64($l11 + 832));
$t89 = namespace\__loadI64($l11 + 824);
$l15 = (int)(($l12 < -6917529027641081856));
$l13 = ($l15) ? (((($l12 >> 56) & 255)) & 31) : $t89;
$t90 = namespace\__loadI32($l11 + 816);
$l15 = ($l15) ? (($l11 + 816) & 0xFFFFFFFF) : $t90;
$l12 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 !== $l12))) { goto B377; }
$l12 = $l13;
goto B185;
B377:
$l7 = (namespace\__loadI328U($l15));
if ((((int)(($l7 < 33))) & (((namespace\__shru64(4294981120, $l7)) & 0xFFFFFFFF)))) { goto B185; }
if ((($l7 === 40))) { goto B185; }
$l15 = ($l15 + 1) & 0xFFFFFFFF;
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : namespace\__add64($l12, 1));
continue 1;
}
B363:
$l12 = (namespace\__loadI64($l11 + 832));
$t96 = namespace\__loadI64($l11 + 824);
if (((((($l12 < -6917529027641081856)) ? (((($l12 >> 56) & 255)) & 31) : $t96) === 0))) { goto B186; }
F1024::run(($l11 + 312) & 0xFFFFFFFF, ($l11 + 816) & 0xFFFFFFFF, 44);
if ((((namespace\__loadI64($l11 + 832)) < 1))) { goto B400; }
namespace\f64(($l11 + 816) & 0xFFFFFFFF);
B400:
namespace\__storeI64($l11 + 576, 0);
namespace\__storeI64($l11 + 584, 0);
namespace\__storeI64($l11 + 592, 0);
$l31 = (namespace\__loadI64($l11 + 328));
$l30 = (namespace\__loadI64($l11 + 320));
$l13 = $l30;
$l19 = (namespace\__loadI32($l11 + 312));
$l15 = $l19;
$l12 = (namespace\__loadI64($l11 + 880));
$t104 = namespace\__loadI64($l11 + 872);
if (((((int)((((($l12 < -6917529027641081856)) ? (((($l12 >> 56) & 255)) & 31) : $t104) === 0))) === 0))) { goto B188; }
$l12 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l12 === $l16))) { goto B187; }
$t107 = namespace\__loadI64($l11 + 584);
if ((((255 ^ \PHP_INT_MIN) < ($t107 ^ \PHP_INT_MIN)))) { goto B187; }
$l29 = (\is_int($v64 = $l12 + 1) ? $v64 : namespace\__add64($l12, 1));
$l17 = ($l14 + (namespace\__mul32((($l12 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l13 = $l30;
$l15 = $l19;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === 0))) { goto B434; }
$t110 = namespace\__loadI64($l11 + 584);
if ((((255 ^ \PHP_INT_MIN) < ($t110 ^ \PHP_INT_MIN)))) { goto B434; }
F2323::run(($l11 + 120) & 0xFFFFFFFF, $l17, $l15);
$l12 = (namespace\__loadI64($l11 + 136));
namespace\__storeI64($l11 + 544, $l12);
$l28 = (namespace\__loadI64($l11 + 128));
namespace\__storeI64($l11 + 536, $l28);
namespace\__storeI64($l11 + 528, (namespace\__loadI64($l11 + 120)));
if (((((($l12 < -6917529027641081856)) ? (((($l12 >> 56) & 255)) & 31) : $l28) === 0))) { goto B452; }
$l7 = (namespace\f74(($l11 + 576) & 0xFFFFFFFF, 24, 2084747895));
namespace\__storeI64($l7 + 16, (namespace\__loadI64($l11 + 544)));
namespace\__storeI64($l7 + 8, (namespace\__loadI64($l11 + 536)));
namespace\__storeI64($l7, (namespace\__loadI64($l11 + 528)));
goto B451;
B452:
if ((($l12 < 1))) { goto B451; }
namespace\f64(($l11 + 528) & 0xFFFFFFFF);
B451:
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
$l15 = ($l15 + 24) & 0xFFFFFFFF;
continue 1;
}
B434:
$l12 = $l29;
continue 1;
}
B191:
if ((((namespace\__loadI64($l11 + 880)) < 1))) { goto B189; }
B190:
namespace\f64(($l11 + 864) & 0xFFFFFFFF);
B189:
$l12 = (namespace\__loadI64($l11 + 848));
if ((($l12 === 0))) { goto B485; }
if ((!(((namespace\__loadI64($l9 + 8)) ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B484; }
$l15 = (namespace\__loadI32($l11 + 840));
F698::run($l11, $l15, $l12);
$l12 = (namespace\__loadI64($l11 + 16));
namespace\__storeI64($l11 + 424, $l12);
namespace\__storeI64($l11 + 416, (namespace\__loadI64($l11 + 8)));
namespace\__storeI64($l11 + 408, (namespace\__loadI64($l11)));
if ((((namespace\__loadI64($l11 + 856)) === 0))) { goto B503; }
namespace\f85($l15);
B503:
F985::run(($l11 + 480) & 0xFFFFFFFF, ($l11 + 408) & 0xFFFFFFFF);
if ((($l12 < 1))) { goto B510; }
namespace\f64(($l11 + 408) & 0xFFFFFFFF);
B510:
$t134 = namespace\__loadI32($l4);
$l12 = (namespace\__loadI64($l4 + 8));
F2322::run($l21, $l16, ($l11 + 480) & 0xFFFFFFFF, $l2, $l3, (($l12 === 0)) ? 1299072 : $t134, $l12, $l9, $l10);
$t136 = namespace\__loadI32($l11 + 480);
$t137 = namespace\__loadI64($l11 + 488);
$t138 = namespace\__loadI64($l11 + 496);
F252::run($t136, $t137, $t138);
goto B26;
B485:
if ((((namespace\__loadI64($l11 + 856)) === 0))) { goto B26; }
namespace\f85((namespace\__loadI6432U($l11 + 840)));
goto B26;
B484:
if ((((namespace\__loadI64($l11 + 856)) === 0))) { goto B26; }
namespace\f85((namespace\__loadI6432U($l11 + 840)));
goto B26;
B188:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === 0))) { goto B187; }
$t146 = namespace\__loadI64($l11 + 584);
if ((((255 ^ \PHP_INT_MIN) < ($t146 ^ \PHP_INT_MIN)))) { goto B187; }
F2323::run(($l11 + 144) & 0xFFFFFFFF, ($l11 + 864) & 0xFFFFFFFF, $l15);
$l12 = (namespace\__loadI64($l11 + 160));
namespace\__storeI64($l11 + 568, $l12);
$l28 = (namespace\__loadI64($l11 + 152));
namespace\__storeI64($l11 + 560, $l28);
namespace\__storeI64($l11 + 552, (namespace\__loadI64($l11 + 144)));
if (((((($l12 < -6917529027641081856)) ? (((($l12 >> 56) & 255)) & 31) : $l28) === 0))) { goto B556; }
$l7 = (namespace\f74(($l11 + 576) & 0xFFFFFFFF, 24, 2084747895));
namespace\__storeI64($l7 + 16, (namespace\__loadI64($l11 + 568)));
namespace\__storeI64($l7 + 8, (namespace\__loadI64($l11 + 560)));
namespace\__storeI64($l7, (namespace\__loadI64($l11 + 552)));
goto B555;
B556:
if ((($l12 < 1))) { goto B555; }
namespace\f64(($l11 + 552) & 0xFFFFFFFF);
B555:
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
$l15 = ($l15 + 24) & 0xFFFFFFFF;
continue 1;
}
B187:
namespace\f346($l19, $l30, $l31);
$l12 = (namespace\__loadI64($l11 + 584));
if ((($l12 === 0))) { goto B580; }
if ((!(((namespace\__loadI64($l9 + 8)) ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B579; }
F2308::run(($l11 + 576) & 0xFFFFFFFF, ($l11 + 792) & 0xFFFFFFFF, $l2, $l3, $l4, $l5, $l6, $l23, $l8, $l9, $l10);
$t161 = namespace\__loadI32($l11 + 576);
$t162 = namespace\__loadI64($l11 + 584);
$t163 = namespace\__loadI64($l11 + 592);
namespace\f346($t161, $t162, $t163);
if ((((namespace\__loadI64($l11 + 808)) < 1))) { goto B183; }
namespace\f64(($l11 + 792) & 0xFFFFFFFF);
goto B183;
B580:
$t166 = namespace\__loadI32($l11 + 576);
$t167 = namespace\__loadI64($l11 + 592);
namespace\f346($t166, 0, $t167);
if ((((namespace\__loadI64($l11 + 808)) < 1))) { goto B183; }
namespace\f64(($l11 + 792) & 0xFFFFFFFF);
goto B183;
B579:
$t170 = namespace\__loadI32($l11 + 576);
$t171 = namespace\__loadI64($l11 + 592);
namespace\f346($t170, $l12, $t171);
if ((((namespace\__loadI64($l11 + 808)) < 1))) { goto B183; }
namespace\f64(($l11 + 792) & 0xFFFFFFFF);
goto B183;
B186:
if ((($l13 < 1))) { goto B617; }
namespace\f64(($l11 + 792) & 0xFFFFFFFF);
$l12 = (namespace\__loadI64($l11 + 832));
B617:
if ((($l12 < 1))) { goto B183; }
namespace\f64(($l11 + 816) & 0xFFFFFFFF);
goto B183;
B185:
namespace\f67(($l11 + 96) & 0xFFFFFFFF, ($l11 + 816) & 0xFFFFFFFF, 0, $l12);
$l30 = (namespace\__loadI64($l11 + 112));
namespace\__storeI64($l11 + 952, $l30);
namespace\__storeI64($l11 + 944, (namespace\__loadI64($l11 + 104)));
namespace\__storeI64($l11 + 936, (namespace\__loadI64($l11 + 96)));
F884::run(($l11 + 72) & 0xFFFFFFFF, ($l11 + 936) & 0xFFFFFFFF);
$l28 = (namespace\__loadI64($l11 + 88));
$l29 = (namespace\__loadI64($l11 + 80));
$l7 = (namespace\__loadI32($l11 + 76));
$l15 = (namespace\__loadI32($l11 + 72));
if ((($l30 < 1))) { goto B646; }
namespace\f64(($l11 + 936) & 0xFFFFFFFF);
B646:
namespace\f67(($l11 + 48) & 0xFFFFFFFF, ($l11 + 816) & 0xFFFFFFFF, $l12, $l13);
$l12 = (namespace\__loadI64($l11 + 64));
namespace\__storeI64($l11 + 928, $l12);
namespace\__storeI64($l11 + 920, (namespace\__loadI64($l11 + 56)));
namespace\__storeI64($l11 + 912, (namespace\__loadI64($l11 + 48)));
namespace\f65(($l11 + 24) & 0xFFFFFFFF, ($l11 + 912) & 0xFFFFFFFF);
$l13 = (namespace\__loadI64($l11 + 40));
$l30 = (namespace\__loadI64($l11 + 32));
$l17 = (namespace\__loadI32($l11 + 28));
$l19 = (namespace\__loadI32($l11 + 24));
if ((($l12 < 1))) { goto B668; }
namespace\f64(($l11 + 912) & 0xFFFFFFFF);
B668:
if ((((namespace\__loadI64($l11 + 832)) < 1))) { goto B673; }
namespace\f64(($l11 + 816) & 0xFFFFFFFF);
B673:
namespace\__storeI32($l11 + 772, $l7);
namespace\__storeI32($l11 + 768, $l15);
namespace\__storeI64($l11 + 760, $l13);
namespace\__storeI64($l11 + 752, $l30);
namespace\__storeI32($l11 + 748, $l17);
namespace\__storeI32($l11 + 744, $l19);
namespace\__storeI64($l11 + 784, $l28);
namespace\__storeI64($l11 + 776, $l29);
$l7 = 0;
$l17 = (int)(($l28 < -6917529027641081856));
$l12 = namespace\__add64((($l17) ? (((($l28 >> 56) & 255)) & 31) : $l29), -6);
if ((((4 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B688; }
$t196 = ($l12 & 0xFFFFFFFF);
if ($t196 === 0) { goto B695; } elseif ($t196 === 1) { goto B688; } elseif ($t196 === 2) { goto B688; } elseif ($t196 === 3) { goto B693; } elseif ($t196 === 4) { goto B694; } else { goto B695; }
B695:
if (((namespace\f21(($l17) ? (($l11 + 768) & 0xFFFFFFFF) : $l15, 1060530, 6)))) { goto B688; }
if ((($l28 < 1))) { goto B702; }
namespace\f64(($l11 + 768) & 0xFFFFFFFF);
B702:
$l15 = (F1907::run(($l11 + 744) & 0xFFFFFFFF, $l5, $l6));
if ((((namespace\__loadI64($l11 + 760)) < 1))) { goto B709; }
namespace\f64(($l11 + 744) & 0xFFFFFFFF);
B709:
if (((($l15 & 1) === 0))) { goto B715; }
F2308::run($l0, ($l11 + 792) & 0xFFFFFFFF, $l2, $l3, $l4, $l5, $l6, $l23, $l8, $l9, $l10);
if ((((namespace\__loadI64($l11 + 808)) < 1))) { goto B183; }
namespace\f64(($l11 + 792) & 0xFFFFFFFF);
goto B183;
B715:
if ((((namespace\__loadI64($l11 + 808)) < 1))) { goto B183; }
namespace\f64(($l11 + 792) & 0xFFFFFFFF);
goto B183;
B694:
$l7 = (int)(((namespace\f21(($l17) ? (($l11 + 768) & 0xFFFFFFFF) : $l15, 1053870, 10)) === 0));
goto B688;
B693:
if (((namespace\f21(($l17) ? (($l11 + 768) & 0xFFFFFFFF) : $l15, 1052559, 9)))) { goto B688; }
if ((($l28 < 1))) { goto B738; }
namespace\f64(($l11 + 768) & 0xFFFFFFFF);
B738:
$l15 = (F1816::run(($l11 + 744) & 0xFFFFFFFF));
if ((((namespace\__loadI64($l11 + 760)) < 1))) { goto B745; }
namespace\f64(($l11 + 744) & 0xFFFFFFFF);
B745:
if (((($l15 & 1) === 0))) { goto B751; }
F2308::run($l0, ($l11 + 792) & 0xFFFFFFFF, $l2, $l3, $l4, $l5, $l6, $l23, $l8, $l9, $l10);
if ((((namespace\__loadI64($l11 + 808)) < 1))) { goto B183; }
namespace\f64(($l11 + 792) & 0xFFFFFFFF);
goto B183;
B751:
if ((((namespace\__loadI64($l11 + 808)) < 1))) { goto B183; }
namespace\f64(($l11 + 792) & 0xFFFFFFFF);
goto B183;
B688:
if ((($l28 < 1))) { goto B767; }
namespace\f64(($l11 + 768) & 0xFFFFFFFF);
B767:
if ((($l7 === 0))) { goto B775; }
F1376::run(($l11 + 696) & 0xFFFFFFFF, ($l11 + 744) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l11 + 760)) < 1))) { goto B779; }
namespace\f64(($l11 + 744) & 0xFFFFFFFF);
B779:
$l28 = (namespace\__loadI64($l27));
namespace\__storeI64($l27, 0);
$l13 = (namespace\__loadI64($l27 + 8));
namespace\__storeI64($l27 + 8, 0);
$l12 = (namespace\__loadI64($l27 + 16));
namespace\__storeI64($l27 + 16, 0);
namespace\__storeI64($l11 + 688, (namespace\__loadI64($l11 + 712)));
namespace\__storeI64($l11 + 680, (namespace\__loadI64($l11 + 704)));
namespace\__storeI64($l11 + 672, (namespace\__loadI64($l11 + 696)));
namespace\__storeI64($l11 + 696, 0);
namespace\__storeI64($l11 + 704, 0);
namespace\__storeI64($l11 + 712, 0);
namespace\__storeI64($l11 + 648, $l28);
namespace\__storeI64($l11 + 656, $l13);
namespace\__storeI64($l11 + 664, $l12);
if (((((($l12 < -6917529027641081856)) ? (((($l12 >> 56) & 255)) & 31) : $l13) === 0))) { goto B774; }
namespace\__storeI64($l26, (namespace\__loadI64($l11 + 648)));
namespace\__storeI64($l26 + 8, (namespace\__loadI64($l11 + 656)));
namespace\__storeI64($l26 + 16, (namespace\__loadI64($l11 + 664)));
namespace\__storeI64($l11 + 352, (namespace\__loadI64($l11 + 688)));
namespace\__storeI64($l11 + 344, (namespace\__loadI64($l11 + 680)));
namespace\__storeI64($l11 + 336, (namespace\__loadI64($l11 + 672)));
$t237 = namespace\f74($l4, 48, 2084747895);
namespace\__copy($__bloodpdfEngineM, $t237, ($l11 + 336) & 0xFFFFFFFF, 48);
F2308::run($l0, ($l11 + 792) & 0xFFFFFFFF, $l2, $l3, $l4, $l5, $l6, $l23, $l8, $l9, $l10);
if ((((namespace\__loadI64($l11 + 808)) < 1))) { goto B823; }
namespace\f64(($l11 + 792) & 0xFFFFFFFF);
B823:
$l12 = (namespace\__loadI64($l4 + 8));
if ((($l12 === 0))) { goto B773; }
$l12 = (\is_int($v64 = $l12 + -1) ? $v64 : namespace\__add64($l12, -1));
namespace\__storeI64($l4 + 8, $l12);
$t242 = namespace\__loadI32($l4);
namespace\__copy($__bloodpdfEngineM, ($l11 + 600) & 0xFFFFFFFF, ($t242 + (namespace\__mul32((($l12 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF, 48);
goto B772;
B775:
if ((((namespace\__loadI64($l11 + 760)) < 1))) { goto B839; }
namespace\f64(($l11 + 744) & 0xFFFFFFFF);
B839:
if ((((namespace\__loadI64($l11 + 808)) < 1))) { goto B183; }
namespace\f64(($l11 + 792) & 0xFFFFFFFF);
goto B183;
B774:
if ((($l12 < 1))) { goto B851; }
namespace\f64(($l11 + 648) & 0xFFFFFFFF);
B851:
if ((((namespace\__loadI64($l11 + 688)) < 1))) { goto B856; }
namespace\f64(($l11 + 672) & 0xFFFFFFFF);
B856:
if ((((namespace\__loadI64($l11 + 808)) < 1))) { goto B183; }
namespace\f64(($l11 + 792) & 0xFFFFFFFF);
goto B183;
B773:
namespace\__storeI64($l25, 0);
namespace\__storeI64($l25 + 8, 0);
namespace\__storeI32($l25 + 16, 0);
namespace\__storeI64($l24, 0);
namespace\__storeI64($l24 + 8, 0);
namespace\__storeI32($l24 + 16, 0);
namespace\__storeI32($l11 + 600, 1097744);
namespace\__storeI32($l11 + 624, 1097744);
B772:
F2309::run(($l11 + 600) & 0xFFFFFFFF);
goto B183;
B184:
namespace\f67(($l11 + 264) & 0xFFFFFFFF, $l1, $l13, $l20);
$l12 = (namespace\__loadI64($l11 + 280));
namespace\__storeI64($l11 + 520, $l12);
$l13 = (namespace\__loadI64($l11 + 272));
namespace\__storeI64($l11 + 512, $l13);
namespace\__storeI32($l11 + 508, (namespace\__loadI32($l11 + 268)));
$l15 = (namespace\__loadI32($l11 + 264));
namespace\__storeI32($l11 + 504, $l15);
$l7 = (int)(($l12 < -6917529027641081856));
namespace\f98(($l11 + 840) & 0xFFFFFFFF, ($l7) ? (($l11 + 504) & 0xFFFFFFFF) : $l15, ($l7) ? (((($l12 >> 56) & 255)) & 31) : $l13);
if ((((namespace\__loadI64($l11 + 520)) < 1))) { goto B894; }
namespace\f64(($l11 + 504) & 0xFFFFFFFF);
B894:
namespace\f99(($l11 + 840) & 0xFFFFFFFF, 59);
B183:
if (((((namespace\__loadI64($l9 + 8)) ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { continue 1; }
break;
}
if ((((namespace\__loadI64($l11 + 856)) === 0))) { goto B907; }
namespace\f85((namespace\__loadI6432U($l11 + 840)));
B907:
if ((((namespace\__loadI64($l11 + 880)) < 1))) { goto B26; }
namespace\f64(($l11 + 864) & 0xFFFFFFFF);
B26:
$__bloodpdfEngineG0 = ($l11 + 960) & 0xFFFFFFFF;
}
}
