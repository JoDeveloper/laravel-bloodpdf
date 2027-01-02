<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2375 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l12 = ($__bloodpdfEngineG0 - 960) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
namespace\__fill($__bloodpdfEngineM, ($l12 + 696) & 0xFFFFFFFF, 0, 48);
if ((($l7 > 64))) { goto B26; }
$l13 = (namespace\__loadI64($l10 + 8));
if ((!(($l13 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B26; }
if ((((32767 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B26; }
if ((!(((namespace\__loadI64($l9)) ^ \PHP_INT_MIN) < (262144 ^ \PHP_INT_MIN)))) { goto B26; }
if (((namespace\f325($l1, 1233352)) & 1)) { goto B38; }
F1025::run(($l12 + 888) & 0xFFFFFFFF, $l1);
$t8 = namespace\__loadI32($l0);
$l13 = (namespace\__loadI64($l0 + 8));
$t10 = namespace\__loadI32($l4);
$l14 = (namespace\__loadI64($l4 + 8));
F2397::run((($l13 === 0)) ? 1299584 : $t8, $l13, ($l12 + 888) & 0xFFFFFFFF, $l2, $l3, (($l14 === 0)) ? 1299584 : $t10, $l14, $l8, $l9, $l10, $l11);
$t12 = namespace\__loadI32($l12 + 888);
$t13 = namespace\__loadI64($l12 + 896);
$t14 = namespace\__loadI64($l12 + 904);
F244::run($t12, $t13, $t14);
goto B26;
B38:
$l15 = (namespace\__loadI32($l0));
$l16 = ($l15 + 4294967272) & 0xFFFFFFFF;
$l17 = (namespace\__loadI64($l0 + 8));
$l13 = -1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
if ((($l17 === $l13))) { goto B64; }
$l16 = ($l16 + 24) & 0xFFFFFFFF;
if (((((namespace\f325($l16, 1233376)) & 1) === 0))) { continue 1; }
goto B63;
}
B64:
if (((($l17 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B63; }
namespace\__zero24($l12 + 936);
namespace\f94(($l12 + 936) & 0xFFFFFFFF, 1090749, 4);
$l16 = $l15;
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l17 === $l13))) { goto B88; }
$t22 = namespace\__loadI64($l12 + 944);
$l18 = (int)(($l13 === 0));
$l14 = namespace\__add64($t22, (($l18) ? 0 : 2));
$l19 = (namespace\__loadI64((($l16 + 16) & 0xFFFFFFFF)));
$t24 = namespace\__loadI64((($l16 + 8) & 0xFFFFFFFF));
$l20 = (int)(($l19 < -6917529027641081856));
$l21 = ($l20) ? (((($l19 >> 56) & 255)) & 31) : $t24;
$l19 = (\is_int($v64 = $l14 + $l21) ? $v64 : namespace\__add64($l14, $l21));
if (((($l19 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B87; }
$l14 = (\is_int($v64 = $l19 + 1) ? $v64 : namespace\__add64($l19, 1));
if ((($l14 === 0))) { goto B86; }
if (((($l14 ^ \PHP_INT_MIN) < (4097 ^ \PHP_INT_MIN)))) { goto B107; }
if ((((namespace\__loadI64($l12 + 952)) === 0))) { goto B63; }
$l14 = 0;
$l16 = 0;
$l18 = 1098293;
$l20 = (namespace\__loadI32($l12 + 936));
$l13 = 0;
goto B85;
B107:
if (($l18)) { goto B121; }
namespace\f94(($l12 + 936) & 0xFFFFFFFF, 1094849, 2);
B121:
$t32 = namespace\__loadI32($l16);
namespace\f94(($l12 + 936) & 0xFFFFFFFF, ($l20) ? $l16 : $t32, $l21);
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
$l16 = ($l16 + 24) & 0xFFFFFFFF;
continue 1;
}
B88:
namespace\f95(($l12 + 936) & 0xFFFFFFFF, 41);
$l20 = (namespace\__loadI32($l12 + 936));
$l13 = (namespace\__loadI64($l12 + 944));
F706::run(($l12 + 288) & 0xFFFFFFFF, (($l13 === 0)) ? 1299584 : $l20, $l13);
$l14 = (namespace\__loadI64($l12 + 304));
$l13 = (namespace\__loadI64($l12 + 296));
$l16 = (namespace\__loadI32($l12 + 292));
$l18 = (namespace\__loadI32($l12 + 288));
if ((((namespace\__loadI64($l12 + 952)) !== 0))) { goto B85; }
goto B62;
B87:
namespace\f45(1958911641, 44);
namespace\__trap();
B86:
namespace\f45(1958911641, 43);
namespace\__trap();
B85:
namespace\f80($l20);
goto B62;
B63:
$l13 = 0;
$l16 = 0;
$l18 = 1098293;
$l14 = 0;
B62:
namespace\__storeI64($l12 + 880, $l14);
namespace\__storeI64($l12 + 872, $l13);
namespace\__storeI32($l12 + 868, $l16);
namespace\__storeI32($l12 + 864, $l18);
namespace\__storeI64($l12 + 840, 0);
namespace\__storeI64($l12 + 848, 0);
namespace\__storeI64($l12 + 856, 0);
$l22 = (($l17 === 0)) ? 1299584 : $l15;
$l13 = (namespace\__loadI64($l1 + 16));
$t42 = namespace\__loadI64($l1 + 8);
$l16 = (int)(($l13 < -6917529027641081856));
$l19 = ($l16) ? (((($l13 >> 56) & 255)) & 31) : $t42;
$t43 = namespace\__loadI32($l1);
$l23 = ($l16) ? $l1 : $t43;
$l24 = ($l7 + 1) & 0xFFFFFFFF;
$l25 = ($l12 + 628) & 0xFFFFFFFF;
$l26 = (($l12 + 600) & 0xFFFFFFFF) | 4;
$l27 = ((($l12 + 336) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l28 = ((($l12 + 696) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF;
$l21 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l21 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B197; }
$l16 = ($l23 + (($l21 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l14 = $l21;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l19 === $l14))) { goto B203; }
$l7 = (namespace\__loadI328U($l16));
if ((((int)(($l7 < 33))) & (((namespace\__shru64(4294981120, $l7)) & 0xFFFFFFFF)))) { goto B208; }
if ((($l7 === 59))) { goto B208; }
$l20 = 0;
$l21 = $l14;
goto B202;
B208:
$l16 = ($l16 + 1) & 0xFFFFFFFF;
$l14 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
continue 1;
}
B203:
if ((((namespace\__loadI64($l12 + 880)) >= 1))) { goto B196; }
goto B195;
B202:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l29 = $l21;
$l16 = ($l23 + (($l29 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l18 = $l20 & 255;
$l13 = $l29;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l13 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B238; }
$l21 = $l13;
goto B190;
B238:
$l7 = (namespace\__loadI328U($l16));
if ((($l18 === 0))) { goto B235; }
$l21 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
if ((($l7 !== 92))) { goto B249; }
if ((!(($l21 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B249; }
$l16 = ($l16 + 2) & 0xFFFFFFFF;
$l13 = (\is_int($v64 = $l13 + 2) ? $v64 : namespace\__add64($l13, 2));
continue 1;
B249:
break;
}
$l20 = (($l7 === $l18)) ? 0 : $l20;
continue 1;
B235:
$l21 = (\is_int($v64 = $l29 + 1) ? $v64 : namespace\__add64($l29, 1));
if ((($l7 !== 92))) { goto B266; }
if ((!(($l21 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B266; }
$l21 = (\is_int($v64 = $l29 + 2) ? $v64 : namespace\__add64($l29, 2));
goto B265;
B266:
$l20 = $l7;
if ((($l7 === 34))) { continue 1; }
$l20 = $l7;
if ((($l7 === 39))) { continue 1; }
if ((($l7 === 59))) { goto B190; }
if ((($l7 === 123))) { goto B264; }
B265:
$l20 = 0;
continue 1;
B264:
break;
}
$l13 = (namespace\__loadI64($l12 + 848));
if ((($l13 === 0))) { goto B290; }
$l7 = (namespace\__loadI32($l12 + 840));
F706::run(($l12 + 240) & 0xFFFFFFFF, $l7, $l13);
$l13 = (namespace\__loadI64($l12 + 256));
namespace\__storeI64($l12 + 472, $l13);
namespace\__storeI64($l12 + 464, (namespace\__loadI64($l12 + 248)));
namespace\__storeI64($l12 + 456, (namespace\__loadI64($l12 + 240)));
F1025::run(($l12 + 384) & 0xFFFFFFFF, ($l12 + 456) & 0xFFFFFFFF);
if ((($l13 < 1))) { goto B306; }
namespace\f64(($l12 + 456) & 0xFFFFFFFF);
B306:
$l13 = (namespace\__loadI64($l12 + 400));
$l30 = (namespace\__loadI64($l12 + 392));
$l16 = (namespace\__loadI32($l12 + 384));
$t72 = namespace\__loadI32($l4);
$l31 = (namespace\__loadI64($l4 + 8));
F2397::run($l22, $l17, ($l12 + 384) & 0xFFFFFFFF, $l2, $l3, (($l31 === 0)) ? 1299584 : $t72, $l31, $l8, $l9, $l10, $l11);
F244::run($l16, $l30, $l13);
if ((((namespace\__loadI64($l12 + 856)) === 0))) { goto B322; }
namespace\f80($l7);
B322:
namespace\__zero24($l12 + 840);
B290:
namespace\f67(($l12 + 216) & 0xFFFFFFFF, $l1, $l14, $l29);
namespace\__storeI64($l12 + 448, (namespace\__loadI64($l12 + 232)));
namespace\__storeI64($l12 + 440, (namespace\__loadI64($l12 + 224)));
namespace\__storeI64($l12 + 432, (namespace\__loadI64($l12 + 216)));
namespace\f65(($l12 + 192) & 0xFFFFFFFF, ($l12 + 432) & 0xFFFFFFFF);
$l13 = (namespace\__loadI64($l12 + 208));
$l14 = (namespace\__loadI64($l12 + 200));
$l16 = (namespace\__loadI32($l12 + 196));
$l7 = (namespace\__loadI32($l12 + 192));
if ((((namespace\__loadI64($l12 + 448)) < 1))) { goto B348; }
namespace\f64(($l12 + 432) & 0xFFFFFFFF);
B348:
namespace\__storeI64($l12 + 832, $l13);
namespace\__storeI64($l12 + 824, $l14);
namespace\__storeI32($l12 + 820, $l16);
namespace\__storeI32($l12 + 816, $l7);
$l13 = (F1772::run($l1, $l29));
namespace\f67(($l12 + 168) & 0xFFFFFFFF, $l1, $l21, $l13);
$l14 = (namespace\__loadI64($l12 + 184));
namespace\__storeI64($l12 + 808, $l14);
namespace\__storeI64($l12 + 800, (namespace\__loadI64($l12 + 176)));
namespace\__storeI64($l12 + 792, (namespace\__loadI64($l12 + 168)));
$l21 = ((($l13 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN))) ? ((\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1))) : $l19;
if (((((namespace\f66(($l12 + 816) & 0xFFFFFFFF, 1233328)) & 1) === 0))) { goto B369; }
$l13 = (namespace\__loadI64($l12 + 832));
$t92 = namespace\__loadI64($l12 + 824);
$l16 = (int)(($l13 < -6917529027641081856));
$l14 = ($l16) ? (((($l13 >> 56) & 255)) & 31) : $t92;
$t93 = namespace\__loadI32($l12 + 816);
$l16 = ($l16) ? (($l12 + 816) & 0xFFFFFFFF) : $t93;
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 !== $l13))) { goto B383; }
$l13 = $l14;
goto B191;
B383:
$l7 = (namespace\__loadI328U($l16));
if ((((int)(($l7 < 33))) & (((namespace\__shru64(4294981120, $l7)) & 0xFFFFFFFF)))) { goto B191; }
if ((($l7 === 40))) { goto B191; }
$l16 = ($l16 + 1) & 0xFFFFFFFF;
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
continue 1;
}
B369:
$l13 = (namespace\__loadI64($l12 + 832));
$t99 = namespace\__loadI64($l12 + 824);
if (((((($l13 < -6917529027641081856)) ? (((($l13 >> 56) & 255)) & 31) : $t99) === 0))) { goto B192; }
F1062::run(($l12 + 312) & 0xFFFFFFFF, ($l12 + 816) & 0xFFFFFFFF, 44);
if ((((namespace\__loadI64($l12 + 832)) < 1))) { goto B406; }
namespace\f64(($l12 + 816) & 0xFFFFFFFF);
B406:
namespace\__storeI64($l12 + 576, 0);
namespace\__storeI64($l12 + 584, 0);
namespace\__storeI64($l12 + 592, 0);
$l32 = (namespace\__loadI64($l12 + 328));
$l31 = (namespace\__loadI64($l12 + 320));
$l14 = $l31;
$l20 = (namespace\__loadI32($l12 + 312));
$l16 = $l20;
$l13 = (namespace\__loadI64($l12 + 880));
$t107 = namespace\__loadI64($l12 + 872);
if (((((int)((((($l13 < -6917529027641081856)) ? (((($l13 >> 56) & 255)) & 31) : $t107) === 0))) === 0))) { goto B194; }
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === $l17))) { goto B193; }
$t110 = namespace\__loadI64($l12 + 584);
if ((((255 ^ \PHP_INT_MIN) < ($t110 ^ \PHP_INT_MIN)))) { goto B193; }
$l30 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
$l18 = ($l15 + (namespace\__mul32((($l13 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l14 = $l31;
$l16 = $l20;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === 0))) { goto B440; }
$t113 = namespace\__loadI64($l12 + 584);
if ((((255 ^ \PHP_INT_MIN) < ($t113 ^ \PHP_INT_MIN)))) { goto B440; }
F2398::run(($l12 + 120) & 0xFFFFFFFF, $l18, $l16);
$l13 = (namespace\__loadI64($l12 + 136));
namespace\__storeI64($l12 + 544, $l13);
$l29 = (namespace\__loadI64($l12 + 128));
namespace\__storeI64($l12 + 536, $l29);
namespace\__storeI64($l12 + 528, (namespace\__loadI64($l12 + 120)));
if (((((($l13 < -6917529027641081856)) ? (((($l13 >> 56) & 255)) & 31) : $l29) === 0))) { goto B458; }
$l7 = (namespace\f69(($l12 + 576) & 0xFFFFFFFF, 24, 2084747895));
namespace\__storeI64($l7 + 16, (namespace\__loadI64($l12 + 544)));
namespace\__storeI64($l7 + 8, (namespace\__loadI64($l12 + 536)));
namespace\__storeI64($l7, (namespace\__loadI64($l12 + 528)));
goto B457;
B458:
if ((($l13 < 1))) { goto B457; }
namespace\f64(($l12 + 528) & 0xFFFFFFFF);
B457:
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
$l16 = ($l16 + 24) & 0xFFFFFFFF;
continue 1;
}
B440:
$l13 = $l30;
continue 1;
}
B197:
if ((((namespace\__loadI64($l12 + 880)) < 1))) { goto B195; }
B196:
namespace\f64(($l12 + 864) & 0xFFFFFFFF);
B195:
$l13 = (namespace\__loadI64($l12 + 848));
if ((($l13 === 0))) { goto B493; }
$l14 = (namespace\__loadI64($l10 + 8));
if ((!(($l14 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B492; }
if ((!(($l14 ^ \PHP_INT_MIN) < (32768 ^ \PHP_INT_MIN)))) { goto B491; }
if ((!(((namespace\__loadI64($l9)) ^ \PHP_INT_MIN) < (262144 ^ \PHP_INT_MIN)))) { goto B490; }
$l16 = (namespace\__loadI32($l12 + 840));
F706::run($l12, $l16, $l13);
$l13 = (namespace\__loadI64($l12 + 16));
namespace\__storeI64($l12 + 424, $l13);
namespace\__storeI64($l12 + 416, (namespace\__loadI64($l12 + 8)));
namespace\__storeI64($l12 + 408, (namespace\__loadI64($l12)));
if ((((namespace\__loadI64($l12 + 856)) === 0))) { goto B517; }
namespace\f80($l16);
B517:
F1025::run(($l12 + 480) & 0xFFFFFFFF, ($l12 + 408) & 0xFFFFFFFF);
if ((($l13 < 1))) { goto B524; }
namespace\f64(($l12 + 408) & 0xFFFFFFFF);
B524:
$t140 = namespace\__loadI32($l4);
$l13 = (namespace\__loadI64($l4 + 8));
F2397::run($l22, $l17, ($l12 + 480) & 0xFFFFFFFF, $l2, $l3, (($l13 === 0)) ? 1299584 : $t140, $l13, $l8, $l9, $l10, $l11);
$t142 = namespace\__loadI32($l12 + 480);
$t143 = namespace\__loadI64($l12 + 488);
$t144 = namespace\__loadI64($l12 + 496);
F244::run($t142, $t143, $t144);
goto B26;
B493:
if ((((namespace\__loadI64($l12 + 856)) === 0))) { goto B26; }
namespace\f80((namespace\__loadI6432U($l12 + 840)));
goto B26;
B492:
if ((((namespace\__loadI64($l12 + 856)) === 0))) { goto B26; }
namespace\f80((namespace\__loadI6432U($l12 + 840)));
goto B26;
B491:
if ((((namespace\__loadI64($l12 + 856)) === 0))) { goto B26; }
namespace\f80((namespace\__loadI6432U($l12 + 840)));
goto B26;
B490:
if ((((namespace\__loadI64($l12 + 856)) === 0))) { goto B26; }
namespace\f80((namespace\__loadI6432U($l12 + 840)));
goto B26;
B194:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === 0))) { goto B193; }
$t158 = namespace\__loadI64($l12 + 584);
if ((((255 ^ \PHP_INT_MIN) < ($t158 ^ \PHP_INT_MIN)))) { goto B193; }
F2398::run(($l12 + 144) & 0xFFFFFFFF, ($l12 + 864) & 0xFFFFFFFF, $l16);
$l13 = (namespace\__loadI64($l12 + 160));
namespace\__storeI64($l12 + 568, $l13);
$l29 = (namespace\__loadI64($l12 + 152));
namespace\__storeI64($l12 + 560, $l29);
namespace\__storeI64($l12 + 552, (namespace\__loadI64($l12 + 144)));
if (((((($l13 < -6917529027641081856)) ? (((($l13 >> 56) & 255)) & 31) : $l29) === 0))) { goto B584; }
$l7 = (namespace\f69(($l12 + 576) & 0xFFFFFFFF, 24, 2084747895));
namespace\__storeI64($l7 + 16, (namespace\__loadI64($l12 + 568)));
namespace\__storeI64($l7 + 8, (namespace\__loadI64($l12 + 560)));
namespace\__storeI64($l7, (namespace\__loadI64($l12 + 552)));
goto B583;
B584:
if ((($l13 < 1))) { goto B583; }
namespace\f64(($l12 + 552) & 0xFFFFFFFF);
B583:
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
$l16 = ($l16 + 24) & 0xFFFFFFFF;
continue 1;
}
B193:
namespace\f315($l20, $l31, $l32);
$l13 = (namespace\__loadI64($l12 + 584));
if ((($l13 === 0))) { goto B610; }
$l14 = (namespace\__loadI64($l10 + 8));
if ((!(($l14 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B609; }
if ((!(($l14 ^ \PHP_INT_MIN) < (32768 ^ \PHP_INT_MIN)))) { goto B608; }
if ((!(((namespace\__loadI64($l9)) ^ \PHP_INT_MIN) < (262144 ^ \PHP_INT_MIN)))) { goto B607; }
F2375::run(($l12 + 576) & 0xFFFFFFFF, ($l12 + 792) & 0xFFFFFFFF, $l2, $l3, $l4, $l5, $l6, $l24, $l8, $l9, $l10, $l11);
$t176 = namespace\__loadI32($l12 + 576);
$t177 = namespace\__loadI64($l12 + 584);
$t178 = namespace\__loadI64($l12 + 592);
namespace\f315($t176, $t177, $t178);
if ((((namespace\__loadI64($l12 + 808)) < 1))) { goto B189; }
namespace\f64(($l12 + 792) & 0xFFFFFFFF);
goto B189;
B610:
$t181 = namespace\__loadI32($l12 + 576);
$t182 = namespace\__loadI64($l12 + 592);
namespace\f315($t181, 0, $t182);
if ((((namespace\__loadI64($l12 + 808)) < 1))) { goto B189; }
namespace\f64(($l12 + 792) & 0xFFFFFFFF);
goto B189;
B609:
$t185 = namespace\__loadI32($l12 + 576);
$t186 = namespace\__loadI64($l12 + 592);
namespace\f315($t185, $l13, $t186);
if ((((namespace\__loadI64($l12 + 808)) < 1))) { goto B189; }
namespace\f64(($l12 + 792) & 0xFFFFFFFF);
goto B189;
B608:
$t189 = namespace\__loadI32($l12 + 576);
$t190 = namespace\__loadI64($l12 + 592);
namespace\f315($t189, $l13, $t190);
if ((((namespace\__loadI64($l12 + 808)) < 1))) { goto B189; }
namespace\f64(($l12 + 792) & 0xFFFFFFFF);
goto B189;
B607:
$t193 = namespace\__loadI32($l12 + 576);
$t194 = namespace\__loadI64($l12 + 592);
namespace\f315($t193, $l13, $t194);
if ((((namespace\__loadI64($l12 + 808)) < 1))) { goto B189; }
namespace\f64(($l12 + 792) & 0xFFFFFFFF);
goto B189;
B192:
if ((($l14 < 1))) { goto B671; }
namespace\f64(($l12 + 792) & 0xFFFFFFFF);
$l13 = (namespace\__loadI64($l12 + 832));
B671:
if ((($l13 < 1))) { goto B189; }
namespace\f64(($l12 + 816) & 0xFFFFFFFF);
goto B189;
B191:
namespace\f67(($l12 + 96) & 0xFFFFFFFF, ($l12 + 816) & 0xFFFFFFFF, 0, $l13);
$l31 = (namespace\__loadI64($l12 + 112));
namespace\__storeI64($l12 + 952, $l31);
namespace\__storeI64($l12 + 944, (namespace\__loadI64($l12 + 104)));
namespace\__storeI64($l12 + 936, (namespace\__loadI64($l12 + 96)));
F284::run(($l12 + 72) & 0xFFFFFFFF, ($l12 + 936) & 0xFFFFFFFF);
$l29 = (namespace\__loadI64($l12 + 88));
$l30 = (namespace\__loadI64($l12 + 80));
$l7 = (namespace\__loadI32($l12 + 76));
$l16 = (namespace\__loadI32($l12 + 72));
if ((($l31 < 1))) { goto B700; }
namespace\f64(($l12 + 936) & 0xFFFFFFFF);
B700:
namespace\f67(($l12 + 48) & 0xFFFFFFFF, ($l12 + 816) & 0xFFFFFFFF, $l13, $l14);
$l13 = (namespace\__loadI64($l12 + 64));
namespace\__storeI64($l12 + 928, $l13);
namespace\__storeI64($l12 + 920, (namespace\__loadI64($l12 + 56)));
namespace\__storeI64($l12 + 912, (namespace\__loadI64($l12 + 48)));
namespace\f65(($l12 + 24) & 0xFFFFFFFF, ($l12 + 912) & 0xFFFFFFFF);
$l14 = (namespace\__loadI64($l12 + 40));
$l31 = (namespace\__loadI64($l12 + 32));
$l18 = (namespace\__loadI32($l12 + 28));
$l20 = (namespace\__loadI32($l12 + 24));
if ((($l13 < 1))) { goto B722; }
namespace\f64(($l12 + 912) & 0xFFFFFFFF);
B722:
if ((((namespace\__loadI64($l12 + 832)) < 1))) { goto B727; }
namespace\f64(($l12 + 816) & 0xFFFFFFFF);
B727:
namespace\__storeI32($l12 + 772, $l7);
namespace\__storeI32($l12 + 768, $l16);
namespace\__storeI64($l12 + 760, $l14);
namespace\__storeI64($l12 + 752, $l31);
namespace\__storeI32($l12 + 748, $l18);
namespace\__storeI32($l12 + 744, $l20);
namespace\__storeI64($l12 + 784, $l29);
namespace\__storeI64($l12 + 776, $l30);
$l7 = 0;
$l18 = (int)(($l29 < -6917529027641081856));
$l13 = namespace\__add64((($l18) ? (((($l29 >> 56) & 255)) & 31) : $l30), -6);
if ((((4 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B742; }
$t219 = ($l13 & 0xFFFFFFFF);
if ($t219 === 0) { goto B749; } elseif ($t219 === 1) { goto B742; } elseif ($t219 === 2) { goto B742; } elseif ($t219 === 3) { goto B747; } elseif ($t219 === 4) { goto B748; } else { goto B749; }
B749:
if (((namespace\f21(($l18) ? (($l12 + 768) & 0xFFFFFFFF) : $l16, 1060937, 6)))) { goto B742; }
if ((($l29 < 1))) { goto B756; }
namespace\f64(($l12 + 768) & 0xFFFFFFFF);
B756:
$l16 = (F1927::run(($l12 + 744) & 0xFFFFFFFF, $l5, $l6));
if ((((namespace\__loadI64($l12 + 760)) < 1))) { goto B763; }
namespace\f64(($l12 + 744) & 0xFFFFFFFF);
B763:
if (((($l16 & 1) === 0))) { goto B769; }
F2375::run($l0, ($l12 + 792) & 0xFFFFFFFF, $l2, $l3, $l4, $l5, $l6, $l24, $l8, $l9, $l10, $l11);
if ((((namespace\__loadI64($l12 + 808)) < 1))) { goto B189; }
namespace\f64(($l12 + 792) & 0xFFFFFFFF);
goto B189;
B769:
if ((((namespace\__loadI64($l12 + 808)) < 1))) { goto B189; }
namespace\f64(($l12 + 792) & 0xFFFFFFFF);
goto B189;
B748:
$l7 = (int)(((namespace\f21(($l18) ? (($l12 + 768) & 0xFFFFFFFF) : $l16, 1053987, 10)) === 0));
goto B742;
B747:
if (((namespace\f21(($l18) ? (($l12 + 768) & 0xFFFFFFFF) : $l16, 1052658, 9)))) { goto B742; }
if ((($l29 < 1))) { goto B792; }
namespace\f64(($l12 + 768) & 0xFFFFFFFF);
B792:
$l16 = (F1828::run(($l12 + 744) & 0xFFFFFFFF));
if ((((namespace\__loadI64($l12 + 760)) < 1))) { goto B799; }
namespace\f64(($l12 + 744) & 0xFFFFFFFF);
B799:
if (((($l16 & 1) === 0))) { goto B805; }
F2375::run($l0, ($l12 + 792) & 0xFFFFFFFF, $l2, $l3, $l4, $l5, $l6, $l24, $l8, $l9, $l10, $l11);
if ((((namespace\__loadI64($l12 + 808)) < 1))) { goto B189; }
namespace\f64(($l12 + 792) & 0xFFFFFFFF);
goto B189;
B805:
if ((((namespace\__loadI64($l12 + 808)) < 1))) { goto B189; }
namespace\f64(($l12 + 792) & 0xFFFFFFFF);
goto B189;
B742:
if ((($l29 < 1))) { goto B821; }
namespace\f64(($l12 + 768) & 0xFFFFFFFF);
B821:
if ((($l7 === 0))) { goto B829; }
F1378::run(($l12 + 696) & 0xFFFFFFFF, ($l12 + 744) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l12 + 760)) < 1))) { goto B833; }
namespace\f64(($l12 + 744) & 0xFFFFFFFF);
B833:
$l29 = (namespace\__loadI64($l28));
namespace\__storeI64($l28, 0);
$l14 = (namespace\__loadI64($l28 + 8));
namespace\__storeI64($l28 + 8, 0);
$l13 = (namespace\__loadI64($l28 + 16));
namespace\__storeI64($l28 + 16, 0);
namespace\__storeI64($l12 + 688, (namespace\__loadI64($l12 + 712)));
namespace\__storeI64($l12 + 680, (namespace\__loadI64($l12 + 704)));
namespace\__storeI64($l12 + 672, (namespace\__loadI64($l12 + 696)));
namespace\__storeI64($l12 + 696, 0);
namespace\__storeI64($l12 + 704, 0);
namespace\__storeI64($l12 + 712, 0);
namespace\__storeI64($l12 + 648, $l29);
namespace\__storeI64($l12 + 656, $l14);
namespace\__storeI64($l12 + 664, $l13);
if (((((($l13 < -6917529027641081856)) ? (((($l13 >> 56) & 255)) & 31) : $l14) === 0))) { goto B828; }
namespace\__storeI64($l27, (namespace\__loadI64($l12 + 648)));
namespace\__storeI64($l27 + 8, (namespace\__loadI64($l12 + 656)));
namespace\__storeI64($l27 + 16, (namespace\__loadI64($l12 + 664)));
namespace\__storeI64($l12 + 352, (namespace\__loadI64($l12 + 688)));
namespace\__storeI64($l12 + 344, (namespace\__loadI64($l12 + 680)));
namespace\__storeI64($l12 + 336, (namespace\__loadI64($l12 + 672)));
$t260 = namespace\f69($l4, 48, 2084747895);
namespace\__copy($__bloodpdfEngineM, $t260, ($l12 + 336) & 0xFFFFFFFF, 48);
F2375::run($l0, ($l12 + 792) & 0xFFFFFFFF, $l2, $l3, $l4, $l5, $l6, $l24, $l8, $l9, $l10, $l11);
if ((((namespace\__loadI64($l12 + 808)) < 1))) { goto B877; }
namespace\f64(($l12 + 792) & 0xFFFFFFFF);
B877:
$l13 = (namespace\__loadI64($l4 + 8));
if ((($l13 === 0))) { goto B827; }
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
namespace\__storeI64($l4 + 8, $l13);
$t265 = namespace\__loadI32($l4);
namespace\__copy($__bloodpdfEngineM, ($l12 + 600) & 0xFFFFFFFF, ($t265 + (namespace\__mul32((($l13 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF, 48);
goto B826;
B829:
if ((((namespace\__loadI64($l12 + 760)) < 1))) { goto B893; }
namespace\f64(($l12 + 744) & 0xFFFFFFFF);
B893:
if ((((namespace\__loadI64($l12 + 808)) < 1))) { goto B189; }
namespace\f64(($l12 + 792) & 0xFFFFFFFF);
goto B189;
B828:
if ((($l13 < 1))) { goto B905; }
namespace\f64(($l12 + 648) & 0xFFFFFFFF);
B905:
if ((((namespace\__loadI64($l12 + 688)) < 1))) { goto B910; }
namespace\f64(($l12 + 672) & 0xFFFFFFFF);
B910:
if ((((namespace\__loadI64($l12 + 808)) < 1))) { goto B189; }
namespace\f64(($l12 + 792) & 0xFFFFFFFF);
goto B189;
B827:
namespace\__storeI64($l26, 0);
namespace\__storeI64($l26 + 8, 0);
namespace\__storeI32($l26 + 16, 0);
namespace\__storeI64($l25, 0);
namespace\__storeI64($l25 + 8, 0);
namespace\__storeI32($l25 + 16, 0);
namespace\__storeI32($l12 + 600, 1098293);
namespace\__storeI32($l12 + 624, 1098293);
B826:
F2376::run(($l12 + 600) & 0xFFFFFFFF);
goto B189;
B190:
namespace\f67(($l12 + 264) & 0xFFFFFFFF, $l1, $l14, $l21);
$l13 = (namespace\__loadI64($l12 + 280));
namespace\__storeI64($l12 + 520, $l13);
$l14 = (namespace\__loadI64($l12 + 272));
namespace\__storeI64($l12 + 512, $l14);
namespace\__storeI32($l12 + 508, (namespace\__loadI32($l12 + 268)));
$l16 = (namespace\__loadI32($l12 + 264));
namespace\__storeI32($l12 + 504, $l16);
$l7 = (int)(($l13 < -6917529027641081856));
namespace\f94(($l12 + 840) & 0xFFFFFFFF, ($l7) ? (($l12 + 504) & 0xFFFFFFFF) : $l16, ($l7) ? (((($l13 >> 56) & 255)) & 31) : $l14);
if ((((namespace\__loadI64($l12 + 520)) < 1))) { goto B948; }
namespace\f64(($l12 + 504) & 0xFFFFFFFF);
B948:
namespace\f95(($l12 + 840) & 0xFFFFFFFF, 59);
B189:
$l13 = (namespace\__loadI64($l10 + 8));
if ((!(($l13 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B956; }
if ((((32767 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B956; }
if (((((namespace\__loadI64($l9)) ^ \PHP_INT_MIN) < (262144 ^ \PHP_INT_MIN)))) { continue 1; }
B956:
break;
}
if ((((namespace\__loadI64($l12 + 856)) === 0))) { goto B969; }
namespace\f80((namespace\__loadI6432U($l12 + 840)));
B969:
if ((((namespace\__loadI64($l12 + 880)) < 1))) { goto B26; }
namespace\f64(($l12 + 864) & 0xFFFFFFFF);
B26:
$__bloodpdfEngineG0 = ($l12 + 960) & 0xFFFFFFFF;
}
}
