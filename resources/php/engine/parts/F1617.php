<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1617 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0.0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0;
$l28 = 0;
$l29 = 0.0;
$l30 = 0;
$l31 = 0.0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l4 = ($__bloodpdfEngineG0 - 688) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = 0;
if ((((namespace\__loadI328U($l3 + 3081)) !== 1))) { goto B35; }
$t2 = namespace\__loadI328U($l3 + 3079);
$l5 = 44 >> ($t2 & 31);
B35:
$l6 = (namespace\__loadI328U($l3 + 3077));
if (($l6)) { goto B43; }
$l7 = (namespace\__loadI64($l2 + 16));
namespace\__storeI64($l4 + 496, $l7);
namespace\__storeI64($l4 + 488, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l4 + 480, (namespace\__loadI64($l2)));
if ((($l7 > 0))) { goto B55; }
if ((($l7 !== -5764607523034234880))) { goto B42; }
B55:
namespace\f115(($l4 + 480) & 0xFFFFFFFF);
goto B42;
B43:
F957::run(($l4 + 96) & 0xFFFFFFFF, $l2, $l6, 1245920);
namespace\__storeI64($l4 + 496, (namespace\__loadI64($l4 + 112)));
namespace\__storeI64($l4 + 488, (namespace\__loadI64($l4 + 104)));
namespace\__storeI64($l4 + 480, (namespace\__loadI64($l4 + 96)));
B42:
namespace\__storeI64($l4 + 680, (namespace\__loadI64($l4 + 496)));
namespace\__storeI64($l4 + 672, (namespace\__loadI64($l4 + 488)));
namespace\__storeI64($l4 + 664, (namespace\__loadI64($l4 + 480)));
if (((($l5 & 1) === 0))) { goto B80; }
$l8 = (namespace\__loadI328U($l3 + 3079));
F1367::run(($l4 + 48) & 0xFFFFFFFF, ($l4 + 664) & 0xFFFFFFFF, $l8);
$l7 = (namespace\__loadI64($l4 + 64));
$l9 = (namespace\__loadI64($l4 + 56));
$l2 = (namespace\__loadI32($l4 + 52));
$l6 = (namespace\__loadI32($l4 + 48));
if ((((namespace\__loadI64($l4 + 680)) >= 1))) { goto B79; }
goto B78;
B80:
$l8 = (namespace\__loadI328U($l3 + 3079));
$t25 = namespace\__loadF64($l3 + 2872);
F1368::run(($l4 + 72) & 0xFFFFFFFF, ($l4 + 664) & 0xFFFFFFFF, $l8, $t25);
$l7 = (namespace\__loadI64($l4 + 88));
$l9 = (namespace\__loadI64($l4 + 80));
$l2 = (namespace\__loadI32($l4 + 76));
$l6 = (namespace\__loadI32($l4 + 72));
if ((((namespace\__loadI64($l4 + 680)) < 1))) { goto B78; }
B79:
namespace\f64(($l4 + 664) & 0xFFFFFFFF);
B78:
namespace\__storeI32($l4 + 640, $l6);
namespace\__storeI32($l4 + 644, $l2);
namespace\__storeI64($l4 + 648, $l9);
namespace\__storeI64($l4 + 656, $l7);
if (((((($l7 < -6917529027641081856)) ? (((($l7 >> 56) & 255)) & 31) : $l9) !== 0))) { goto B122; }
if ((($l7 < 1))) { goto B125; }
namespace\f64(($l4 + 640) & 0xFFFFFFFF);
B125:
namespace\__fill($__bloodpdfEngineM, $l0, 0, 48);
namespace\__storeI328($l0 + 40, 1);
goto B121;
B122:
$l10 = (F1369::run($l1, $l3));
if (((($l5 & 1) === 0))) { goto B136; }
if (((((namespace\f325(($l4 + 640) & 0xFFFFFFFF, 1233672)) & 1) === 0))) { goto B136; }
$l11 = (namespace\__loadF64($l3 + 2872));
F1407::run(($l4 + 456) & 0xFFFFFFFF, ($l4 + 640) & 0xFFFFFFFF, 10);
$l7 = (namespace\__loadI64($l4 + 656));
$t40 = namespace\__loadI64($l4 + 648);
$l9 = (($l7 < -6917529027641081856)) ? (((($l7 >> 56) & 255)) & 31) : $t40;
$l12 = (namespace\__loadI64($l4 + 472));
$l13 = (namespace\__loadI64($l4 + 464));
$l14 = (namespace\__loadI32($l4 + 456));
if (((($l8 & 255) === 2))) { goto B160; }
if ((($l9 === 0))) { goto B159; }
$t46 = namespace\__loadI32($l4 + 640);
$l5 = (namespace\__loadI328U(((($l7 < -6917529027641081856)) ? (($l4 + 640) & 0xFFFFFFFF) : $t46)));
if ((($l5 === 9))) { goto B158; }
if ((($l5 !== 32))) { goto B157; }
$l15 = 1;
if ((($l7 < 1))) { goto B156; }
namespace\f64(($l4 + 640) & 0xFFFFFFFF);
goto B156;
B160:
if ((($l9 === 0))) { goto B155; }
$t52 = namespace\__loadI32($l4 + 640);
$l5 = (namespace\__loadI328U(((($l7 < -6917529027641081856)) ? (($l4 + 640) & 0xFFFFFFFF) : $t52)));
if ((($l7 < 1))) { goto B183; }
namespace\f64(($l4 + 640) & 0xFFFFFFFF);
B183:
$l15 = (int)((($l5 & 255) === 10));
goto B156;
B159:
namespace\f48(1440726910, 94);
namespace\__trap();
B158:
$l15 = 1;
if ((($l7 < 1))) { goto B156; }
namespace\f64(($l4 + 640) & 0xFFFFFFFF);
goto B156;
B157:
if ((($l7 < 1))) { goto B200; }
namespace\f64(($l4 + 640) & 0xFFFFFFFF);
B200:
$l15 = (int)(($l5 === 10));
B156:
$l16 = ((int)(($l13 === 1))) & ($l15 ^ 1);
$l7 = 0;
$l17 = $l8 & 255;
$l18 = (int)(($l17 === 2));
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l24 = $l7;
$l25 = $l20;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l26 = $l23;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l24 === $l13))) { goto B228; }
$l5 = ($l14 + (namespace\__mul32((($l24 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l7 = (namespace\__loadI64($l5 + 16));
$t59 = namespace\__loadI64($l5 + 8);
$l27 = (($l7 < -6917529027641081856)) ? (((($l7 >> 56) & 255)) & 31) : $t59;
$l28 = 0;
$l20 = 0.0;
$l29 = 0.0;
$l7 = 0;
$l25 = 0.0;
goto B227;
B228:
namespace\f315($l14, $l13, $l12);
namespace\__storeI328($l0 + 41, $l15);
namespace\__storeI328($l0 + 40, $l16 & 1);
namespace\__storeF64($l0 + 32, $l19);
namespace\__storeF64($l0 + 24, $l25);
namespace\__storeF64($l0 + 16, $l21);
namespace\__storeF64($l0 + 8, $l26);
namespace\__storeF64($l0, ((($l8 & 255) === 2)) ? $l26 : $l22);
goto B121;
B227:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l23 = $l22;
$l30 = $l7;
$l2 = ($l30 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = $l7;
if ((($l27 === $l9))) { goto B258; }
$l7 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
$t61 = namespace\__loadI32($l5);
$l6 = (((((namespace\__loadI64($l5 + 16)) < -6917529027641081856)) ? $l5 : $t61) + $l2) & 0xFFFFFFFF;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l6)) !== 9))) { continue 1; }
break;
}
if (((($l30 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B275; }
$l22 = $l23;
goto B274;
B275:
namespace\f574(($l4 + 24) & 0xFFFFFFFF, $l5, $l30, $l9, 1, 2881453821);
namespace\__storeI64($l4 + 632, (namespace\__loadI64($l4 + 40)));
namespace\__storeI64($l4 + 624, (namespace\__loadI64($l4 + 32)));
namespace\__storeI64($l4 + 616, (namespace\__loadI64($l4 + 24)));
$l20 = (F1697::run($l1, $l10, $l3, ($l4 + 616) & 0xFFFFFFFF));
if ((($l23 > $l20))) { goto B290; }
if ((($l20 == $l20))) { goto B289; }
B290:
$l22 = $l23;
goto B288;
B289:
$l22 = $l20;
if ((($l23 != $l20))) { goto B288; }
$l22 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l20))[1]) & (\unpack('q', \pack('e', $l23))[1]))))[1];
B288:
$l2 = (int)(($l28 === 0));
$l23 = ($l2) ? $l20 : $l29;
if (($l2)) { goto B310; }
if ((($l18 === 0))) { goto B309; }
B310:
$l29 = $l23;
goto B308;
B309:
if ((($l19 > $l20))) { goto B308; }
if ((($l20 != $l20))) { goto B308; }
if ((($l19 == $l20))) { goto B323; }
$l19 = $l20;
goto B308;
B323:
$l19 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l20))[1]) & (\unpack('q', \pack('e', $l19))[1]))))[1];
B308:
$l25 = $l25 + $l20;
$l28 = (\is_int($v64 = $l28 + 1) ? $v64 : namespace\__add64($l28, 1));
B274:
if (((((int)(($l11 > (0.001)))) === 0))) { continue 1; }
$l25 = $l11 * ((\floor((namespace\__fdiv(($l25 + (0.001)), $l11)))) + (1.0));
continue 1;
B258:
break;
}
if ((!(($l30 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN)))) { goto B344; }
namespace\f574($l4, $l5, $l30, $l27, 1, 2881453821);
namespace\__storeI64($l4 + 608, (namespace\__loadI64($l4 + 16)));
namespace\__storeI64($l4 + 600, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l4 + 592, (namespace\__loadI64($l4)));
$l20 = (F1697::run($l1, $l10, $l3, ($l4 + 592) & 0xFFFFFFFF));
if ((($l23 > $l20))) { goto B343; }
if ((($l20 != $l20))) { goto B343; }
$l22 = $l20;
if ((($l23 != $l20))) { goto B342; }
$l22 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l20))[1]) & (\unpack('q', \pack('e', $l23))[1]))))[1];
goto B342;
B344:
if ((($l27 === 0))) { goto B366; }
$t88 = namespace\__loadI32($l5);
if ((((namespace\__loadI328U(((((((((namespace\__loadI64($l5 + 16)) < -6917529027641081856)) ? $l5 : $t88) + (($l27 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF))) !== 9))) { goto B366; }
$l20 = ($l18) ? $l20 : (0.0);
$l16 = $l18 & $l16;
B366:
$l31 = $l19;
$l22 = $l23;
goto B341;
B343:
$l22 = $l23;
B342:
$l5 = (int)(($l28 === 0));
$l23 = ($l5) ? $l20 : $l29;
if (($l5)) { goto B387; }
if (($l18)) { goto B387; }
if ((($l19 > $l20))) { goto B386; }
if ((($l20 != $l20))) { goto B386; }
if ((($l19 == $l20))) { goto B396; }
$l31 = $l20;
goto B385;
B396:
$l31 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l20))[1]) & (\unpack('q', \pack('e', $l19))[1]))))[1];
goto B385;
B387:
$l29 = $l23;
B386:
$l31 = $l19;
B385:
$l25 = $l25 + $l20;
$l28 = (\is_int($v64 = $l28 + 1) ? $v64 : namespace\__add64($l28, 1));
B341:
if ((($l26 > $l25))) { goto B413; }
if ((($l25 != $l25))) { goto B413; }
$l23 = $l25;
if ((($l26 != $l25))) { goto B412; }
$l23 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l25))[1]) & (\unpack('q', \pack('e', $l26))[1]))))[1];
goto B412;
B413:
$l23 = $l26;
B412:
$l7 = (\is_int($v64 = $l24 + 1) ? $v64 : namespace\__add64($l24, 1));
if ((($l17 !== 2))) { goto B428; }
if (((((int)(($l24 === 0))) === 0))) { goto B427; }
$l7 = 1;
$l19 = $l31;
$l20 = $l25;
$l21 = $l25;
continue 3;
B428:
if (((((int)(($l24 === 0))) === 0))) { goto B224; }
$l19 = $l31;
$l21 = $l29;
goto B220;
B427:
$l24 = $l7;
$l19 = $l31;
$l26 = $l23;
if ((($l31 > $l25))) { continue 1; }
$l24 = $l7;
$l19 = $l31;
$l26 = $l23;
if ((($l25 != $l25))) { continue 1; }
$l24 = $l7;
$l19 = $l25;
$l26 = $l23;
if ((($l31 != $l25))) { continue 1; }
break;
}
$l19 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l25))[1]) & (\unpack('q', \pack('e', $l31))[1]))))[1];
$l24 = $l7;
continue 1;
B224:
break;
}
if ((($l31 > $l29))) { goto B468; }
if ((($l29 != $l29))) { goto B468; }
if ((($l31 == $l29))) { goto B473; }
$l19 = $l29;
goto B220;
B473:
$l19 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l29))[1]) & (\unpack('q', \pack('e', $l31))[1]))))[1];
goto B220;
B468:
$l19 = $l31;
B220:
$l16 = ((int)((($l28 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) & $l16;
continue 1;
}
B155:
namespace\f48(1440726910, 87);
namespace\__trap();
B136:
$t109 = (($l8 & 255) + 4294967295) & 0xFFFFFFFF;
if ($t109 === 0) { goto B493; } elseif ($t109 === 1) { goto B492; } else { goto B491; }
B493:
$l25 = (F1697::run($l1, $l10, $l3, ($l4 + 640) & 0xFFFFFFFF));
if ((((namespace\__loadI64($l4 + 656)) < 1))) { goto B499; }
namespace\f64(($l4 + 640) & 0xFFFFFFFF);
B499:
if ((($l10 < 14))) { goto B505; }
$t114 = namespace\__loadI64($l1 + 32);
if ((!namespace\__ltu64(((($l10 + 4294967282) & 0xFFFFFFFF)), $t114))) { goto B505; }
$l25 = (($l25 <= (0.0))) ? $l25 : ((\ceil((($l25 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875));
B505:
namespace\__storeI3216($l0 + 40, 1);
namespace\__storeI64($l0 + 32, 0);
namespace\__storeF64($l0 + 24, $l25);
namespace\__storeF64($l0 + 16, $l25);
namespace\__storeF64($l0 + 8, $l25);
namespace\__storeF64($l0, $l25);
goto B121;
B492:
F1407::run(($l4 + 568) & 0xFFFFFFFF, ($l4 + 640) & 0xFFFFFFFF, 10);
if ((((namespace\__loadI64($l4 + 656)) < 1))) { goto B522; }
namespace\f64(($l4 + 640) & 0xFFFFFFFF);
B522:
$l27 = (($l10 + 4294967282) & 0xFFFFFFFF);
$l7 = 0;
$l6 = (namespace\__loadI32($l4 + 568));
$l9 = (namespace\__loadI64($l4 + 576));
$l2 = (int)(($l10 < 14));
$l19 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l23 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l5 = ($l6 + (namespace\__mul32((($l7 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l20 = $l23;
$l31 = $l26;
if ((($l9 === $l7))) { goto B548; }
$l25 = (F1697::run($l1, $l10, $l3, $l5));
if (($l2)) { goto B553; }
$t123 = namespace\__loadI64($l1 + 32);
if ((!(($l27 ^ \PHP_INT_MIN) < ($t123 ^ \PHP_INT_MIN)))) { goto B553; }
$l25 = (($l25 <= (0.0))) ? $l25 : ((\ceil((($l25 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875));
B553:
if ((($l20 > $l25))) { goto B547; }
if ((($l25 != $l25))) { goto B547; }
$l23 = $l25;
if ((($l20 != $l25))) { goto B546; }
$l23 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l25))[1]) & (\unpack('q', \pack('e', $l20))[1]))))[1];
goto B546;
B548:
$t128 = namespace\__loadI64($l4 + 584);
namespace\f315($l6, $l9, $t128);
namespace\__storeI328($l0 + 41, 0);
namespace\__storeI328($l0 + 40, (int)(($l9 === 1)));
namespace\__storeF64($l0 + 32, $l19);
namespace\__storeF64($l0 + 24, $l25);
namespace\__storeF64($l0 + 16, $l31);
namespace\__storeF64($l0 + 8, $l20);
namespace\__storeF64($l0, $l20);
goto B121;
B547:
$l23 = $l20;
B546:
$l5 = ($l5 + 24) & 0xFFFFFFFF;
$l26 = $l25;
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
if ((($l7 === 1))) { continue 1; }
break;
}
$l26 = $l31;
if ((($l19 > $l25))) { continue 1; }
$l26 = $l31;
if ((($l25 != $l25))) { continue 1; }
$l19 = (($l19 == $l25)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l25))[1]) & (\unpack('q', \pack('e', $l19))[1]))))[1]) : $l25;
$l26 = $l31;
continue 1;
}
B491:
$l24 = 0;
$l7 = (namespace\__loadI64($l4 + 656));
$t133 = namespace\__loadI64($l4 + 648);
$l5 = (int)(($l7 < -6917529027641081856));
if ((((($l5) ? (((($l7 >> 56) & 255)) & 31) : $t133) === 0))) { goto B603; }
$t135 = namespace\__loadI32($l4 + 640);
$l5 = (namespace\__loadI328U((($l5) ? (($l4 + 640) & 0xFFFFFFFF) : $t135)));
$l8 = ((int)(($l5 === 32))) | ((int)(($l5 === 10)));
$l11 = -1.0;
$l17 = 0;
$l19 = 0.0;
$l22 = 0.0;
$l26 = 0.0;
$l23 = 0.0;
$l20 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l7 = (namespace\__loadI64($l4 + 656));
$t138 = namespace\__loadI64($l4 + 648);
$l5 = (int)(($l7 < -6917529027641081856));
$l9 = ($l5) ? (((($l7 >> 56) & 255)) & 31) : $t138;
if (((($l9 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN)))) { goto B630; }
$l7 = (F1765::run(($l4 + 640) & 0xFFFFFFFF, $l24, 10));
if (((($l7 ^ \PHP_INT_MIN) < ($l24 ^ \PHP_INT_MIN)))) { goto B627; }
if (((($l9 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B627; }
$t143 = namespace\__loadI32($l4 + 640);
$l5 = ($l5) ? (($l4 + 640) & 0xFFFFFFFF) : $t143;
if ((($l24 === $l9))) { goto B646; }
$t145 = namespace\__loadI328S((($l5 + (($l24 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t145 >= 0x80000000 ? $t145 - 0x100000000 : $t145) <= namespace\__s32(4294967231)))) { goto B626; }
B646:
$l15 = (int)(($l7 === $l9));
if (($l15)) { goto B653; }
$t148 = namespace\__loadI328S((($l5 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t148 >= 0x80000000 ? $t148 - 0x100000000 : $t148) <= namespace\__s32(4294967231)))) { goto B625; }
B653:
namespace\__storeI64($l4 + 448, -5764607523034234880);
namespace\__storeI32($l4 + 436, 0);
$l27 = (\is_int($v64 = $l7 - $l24) ? $v64 : namespace\__sub64($l7, $l24));
namespace\__storeI64($l4 + 440, $l27);
$l5 = ($l5 + (($l24 & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI32($l4 + 432, $l5);
$l16 = (F1371::run($l1, $l10, ($l4 + 432) & 0xFFFFFFFF)) & 1;
if ((($l16 === 0))) { goto B629; }
namespace\__storeI64($l4 + 400, -5764607523034234880);
namespace\__storeI64($l4 + 392, $l27);
namespace\__storeI32($l4 + 388, 0);
namespace\__storeI32($l4 + 384, $l5);
$t152 = namespace\__loadF64($l3 + 2832);
$t153 = namespace\__loadF64($l3 + 2848);
$t154 = namespace\__loadI328U($l3 + 3126);
$t155 = namespace\__loadI328U($l3 + 3127);
$l25 = (F1250::run($l1, $l10, ($l4 + 384) & 0xFFFFFFFF, $t152, $t153, $t154, $t155));
goto B628;
B630:
if ((($l7 < 1))) { goto B683; }
namespace\f64(($l4 + 640) & 0xFFFFFFFF);
B683:
if ((($l10 < 14))) { goto B688; }
$t159 = namespace\__loadI64($l1 + 32);
if ((!namespace\__ltu64(((($l10 + 4294967282) & 0xFFFFFFFF)), $t159))) { goto B688; }
$l20 = (($l20 <= (0.0))) ? $l20 : ((\ceil((($l20 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875));
B688:
namespace\__storeF64($l0 + 32, $l19);
namespace\__storeF64($l0 + 24, $l22);
namespace\__storeF64($l0 + 16, $l26);
namespace\__storeF64($l0 + 8, $l20);
namespace\__storeF64($l0, $l23);
namespace\__storeI328($l0 + 41, $l8 & 1);
namespace\__storeI328($l0 + 40, $l17 & 1);
goto B121;
B629:
namespace\__storeI64($l4 + 424, -5764607523034234880);
namespace\__storeI64($l4 + 416, $l27);
namespace\__storeI32($l4 + 412, 0);
namespace\__storeI32($l4 + 408, $l5);
$l25 = (F1697::run($l1, $l10, $l3, ($l4 + 408) & 0xFFFFFFFF));
B628:
if ((($l20 > $l25))) { goto B624; }
if ((($l25 != $l25))) { goto B624; }
$l31 = $l25;
if ((($l20 != $l25))) { goto B623; }
$l31 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l25))[1]) & (\unpack('q', \pack('e', $l20))[1]))))[1];
goto B623;
B627:
namespace\f48(1440726910, 511);
namespace\__trap();
B626:
namespace\f52(1440726910, 511);
namespace\__trap();
B625:
namespace\f52(1440726910, 511);
namespace\__trap();
B624:
$l31 = $l20;
B623:
$l13 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
$l2 = (F1696::run($l5, $l27));
if (((namespace\__loadI328U($l3 + 3091)))) { goto B736; }
if (((namespace\__loadI328U($l3 + 3086)))) { goto B736; }
$l12 = 0;
$l32 = $l2 & 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l7 = $l12;
if ((!(($l27 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B750; }
$l24 = $l13;
$l20 = $l31;
continue 2;
B750:
namespace\__storeI64($l4 + 328, -5764607523034234880);
namespace\__storeI64($l4 + 320, $l27);
namespace\__storeI32($l4 + 316, 0);
namespace\__storeI32($l4 + 312, $l5);
$l9 = (F1765::run(($l4 + 312) & 0xFFFFFFFF, $l7, 32));
if (((($l9 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B745; }
if (((($l27 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B745; }
if ((($l7 === $l27))) { goto B768; }
$t175 = namespace\__loadI328S((($l5 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t175 >= 0x80000000 ? $t175 - 0x100000000 : $t175) <= namespace\__s32(4294967231)))) { goto B746; }
B768:
$l2 = (int)(($l9 === $l27));
if (($l2)) { goto B775; }
$t178 = namespace\__loadI328S((($l5 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t178 >= 0x80000000 ? $t178 - 0x100000000 : $t178) <= namespace\__s32(4294967231)))) { goto B747; }
B775:
$l12 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
if ((($l9 === $l7))) { continue 1; }
$l33 = $l7 | $l24;
$l9 = (\is_int($v64 = $l9 - $l7) ? $v64 : namespace\__sub64($l9, $l7));
$l6 = ($l5 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l28 = 0;
$l34 = ($l2 & $l15) ^ 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l28 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { continue 2; }
$l7 = ($l32) ? $l9 : $l28;
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l7 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B802; }
namespace\__storeI64($l4 + 304, -5764607523034234880);
namespace\__storeI64($l4 + 296, $l9);
namespace\__storeI32($l4 + 292, 0);
namespace\__storeI32($l4 + 288, $l6);
F155::run(($l4 + 536) & 0xFFFFFFFF, ($l4 + 288) & 0xFFFFFFFF, $l7);
$l30 = (namespace\__loadI64($l4 + 544));
$l2 = (namespace\__loadI32($l4 + 536));
if ((($l2 === 8212))) { goto B821; }
if ((($l2 !== 173))) { goto B820; }
if (((namespace\__loadI328U($l3 + 3088)))) { goto B820; }
if ((!(($l28 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B799; }
$l18 = 1;
if ((($l11 < (0.0)))) { goto B819; }
$l2 = $l14;
$l29 = $l11;
goto B800;
B821:
namespace\__storeI64($l4 + 280, -5764607523034234880);
namespace\__storeI64($l4 + 272, $l9);
namespace\__storeI32($l4 + 268, 0);
namespace\__storeI32($l4 + 264, $l6);
if (((F1349::run(($l4 + 264) & 0xFFFFFFFF, $l7, $l28)) & 1)) { goto B802; }
B820:
$l18 = (namespace\__loadI328U($l3 + 3087));
if ((((($l2 + 4294963643) & 0xFFFFFFFF) < 4294967291))) { goto B853; }
if (($l18 & 1)) { goto B853; }
if ((($l14 === 3660))) { goto B852; }
if (((($l28 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B802; }
goto B852;
B853:
if (($l18 & 1)) { goto B851; }
B852:
if (((F156::run($l2)) & 1)) { goto B850; }
goto B817;
B851:
if ((((($l2 + 4294955007) & 0xFFFFFFFF) < 2))) { goto B850; }
if ((($l2 !== 65292))) { goto B817; }
B850:
if ((!(($l28 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B877; }
if (((((F159::run($l2)) & 1) === 0))) { goto B802; }
B877:
$l30 = (\is_int($v64 = $l7 + $l30) ? $v64 : namespace\__add64($l7, $l30));
if (((($l30 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B815; }
if (((F157::run($l2)) & 1)) { goto B818; }
if ((!(($l30 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B818; }
namespace\__storeI64($l4 + 256, -5764607523034234880);
namespace\__storeI64($l4 + 248, $l9);
namespace\__storeI32($l4 + 244, 0);
namespace\__storeI32($l4 + 240, $l6);
F155::run(($l4 + 520) & 0xFFFFFFFF, ($l4 + 240) & 0xFFFFFFFF, $l30);
$l18 = (namespace\__loadI32($l4 + 520));
if ((($l18 === 8288))) { goto B818; }
$l7 = $l30;
if (((F159::run($l18)) & 1)) { goto B816; }
$l7 = $l30;
goto B801;
B819:
$l2 = $l14;
$t214 = namespace\__loadF64($l3 + 2832);
$t215 = namespace\__loadF64($l3 + 2848);
$t216 = namespace\__loadI328U($l3 + 3126);
$t217 = namespace\__loadI328U($l3 + 3127);
$l29 = (F1250::run($l1, $l10, 1233424, $t214, $t215, $t216, $t217));
$l11 = $l29;
goto B800;
B818:
$l7 = $l30;
goto B816;
B817:
$l30 = (\is_int($v64 = $l7 + $l30) ? $v64 : namespace\__add64($l7, $l30));
if (((($l30 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B815; }
$l7 = $l30;
B816:
if ((((($l2 + 4294959085) & 0xFFFFFFFF) < 2))) { goto B927; }
if ((($l2 === 45))) { goto B926; }
$l14 = $l2;
if ((($l2 !== 63))) { continue 1; }
B927:
namespace\__storeI64($l4 + 232, -5764607523034234880);
namespace\__storeI64($l4 + 224, $l9);
namespace\__storeI32($l4 + 220, 0);
namespace\__storeI32($l4 + 216, $l6);
$l14 = $l2;
if (((((F1348::run(($l4 + 216) & 0xFFFFFFFF, $l7)) & 1) === 0))) { continue 1; }
goto B801;
B926:
$l30 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
if (((($l7 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { goto B803; }
namespace\__storeI64($l4 + 208, -5764607523034234880);
namespace\__storeI64($l4 + 200, $l9);
namespace\__storeI32($l4 + 196, 0);
namespace\__storeI32($l4 + 192, $l6);
$l14 = 45;
$l2 = 45;
if (((((F1370::run(($l4 + 192) & 0xFFFFFFFF, $l28, $l30)) & 1) === 0))) { continue 1; }
goto B801;
B815:
break;
}
namespace\f45(1440726910, 798);
namespace\__trap();
B803:
namespace\f45(1440726910, 857);
namespace\__trap();
B802:
$l2 = $l14;
B801:
if (((($l28 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B970; }
$l30 = 0;
goto B797;
B970:
$l29 = 0.0;
$l18 = 0;
B800:
$l20 = $l25;
$l30 = (\is_int($v64 = $l7 - $l28) ? $v64 : namespace\__sub64($l7, $l28));
if ((($l30 === $l27))) { goto B988; }
$l14 = ((int)((($l7 ^ \PHP_INT_MIN) < ($l28 ^ \PHP_INT_MIN)))) | ((int)((($l9 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN))));
if (($l16)) { goto B993; }
if (($l14)) { goto B982; }
$l2 = ($l6 + (($l28 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t232 = namespace\__loadI328S($l2);
if (((($t232 >= 0x80000000 ? $t232 - 0x100000000 : $t232) <= namespace\__s32(4294967231)))) { goto B987; }
if ((($l7 === $l9))) { goto B1002; }
$t235 = namespace\__loadI328S((($l6 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t235 >= 0x80000000 ? $t235 - 0x100000000 : $t235) <= namespace\__s32(4294967231)))) { goto B986; }
B1002:
namespace\__storeI64($l4 + 184, -5764607523034234880);
namespace\__storeI64($l4 + 176, $l30);
namespace\__storeI32($l4 + 172, 0);
namespace\__storeI32($l4 + 168, $l2);
$l20 = (F1697::run($l1, $l10, $l3, ($l4 + 168) & 0xFFFFFFFF));
goto B988;
B993:
if (($l14)) { goto B985; }
$l14 = ($l6 + (($l28 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t239 = namespace\__loadI328S($l14);
if (((($t239 >= 0x80000000 ? $t239 - 0x100000000 : $t239) <= namespace\__s32(4294967231)))) { goto B984; }
if ((($l7 === $l9))) { goto B1023; }
$t242 = namespace\__loadI328S((($l6 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t242 >= 0x80000000 ? $t242 - 0x100000000 : $t242) <= namespace\__s32(4294967231)))) { goto B983; }
B1023:
namespace\__storeI64($l4 + 160, -5764607523034234880);
namespace\__storeI64($l4 + 152, $l30);
namespace\__storeI32($l4 + 148, 0);
namespace\__storeI32($l4 + 144, $l14);
$l21 = (namespace\__loadF64($l3 + 2832));
$t245 = namespace\__loadF64($l3 + 2848);
$t246 = namespace\__loadI328U($l3 + 3126);
$t247 = namespace\__loadI328U($l3 + 3127);
$l20 = (F1250::run($l1, $l10, ($l4 + 144) & 0xFFFFFFFF, $l21, $t245, $t246, $t247));
if (($l18)) { goto B988; }
if ((($l2 === 0))) { goto B988; }
if ((!(($l7 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B988; }
namespace\__storeI64($l4 + 136, -5764607523034234880);
namespace\__storeI64($l4 + 128, $l9);
namespace\__storeI32($l4 + 124, 0);
namespace\__storeI32($l4 + 120, $l6);
F155::run(($l4 + 504) & 0xFFFFFFFF, ($l4 + 120) & 0xFFFFFFFF, $l7);
$t252 = namespace\__loadI32($l4 + 504);
$t253 = F90::run($l1, $l10, $l2, $t252, $l21);
$l20 = $l20 + $t253;
B988:
$l20 = $l29 + $l20;
if ((($l23 > $l20))) { goto B981; }
if ((($l20 != $l20))) { goto B981; }
$l29 = $l20;
if ((($l23 != $l20))) { goto B980; }
$l29 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l20))[1]) & (\unpack('q', \pack('e', $l23))[1]))))[1];
goto B980;
B987:
namespace\f52(1440726910, 953);
namespace\__trap();
B986:
namespace\f52(1440726910, 953);
namespace\__trap();
B985:
namespace\f48(1440726910, 912);
namespace\__trap();
B984:
namespace\f52(1440726910, 912);
namespace\__trap();
B983:
namespace\f52(1440726910, 912);
namespace\__trap();
B982:
namespace\f48(1440726910, 953);
namespace\__trap();
B981:
$l29 = $l23;
B980:
if (((((int)((($l33 | $l28) === 0))) === 0))) { goto B1088; }
$l26 = $l20;
goto B1087;
B1088:
if ((($l19 > $l20))) { goto B1087; }
if ((($l20 != $l20))) { goto B1087; }
if ((($l19 == $l20))) { goto B1098; }
$l19 = $l20;
goto B1087;
B1098:
$l19 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l20))[1]) & (\unpack('q', \pack('e', $l19))[1]))))[1];
B1087:
if ((((int)(($l7 !== $l9))) | $l34)) { goto B1106; }
$l7 = (namespace\__loadI64($l4 + 656));
$t263 = namespace\__loadI64($l4 + 648);
$l17 = ((int)(($l28 === 0))) & ((int)(($l9 === ((($l7 < -6917529027641081856)) ? (((($l7 >> 56) & 255)) & 31) : $t263))));
if ((($l18 === 0))) { goto B1113; }
$l23 = $l29;
$l22 = $l20;
$l7 = $l9;
goto B799;
B1113:
$l30 = 0;
$l23 = $l29;
$l22 = $l20;
$l7 = $l9;
goto B797;
B1106:
if ((($l18 === 0))) { goto B798; }
$l23 = $l29;
B799:
$l30 = 2;
goto B797;
B798:
$l30 = 0;
$l23 = $l29;
B797:
$l28 = (\is_int($v64 = $l7 + $l30) ? $v64 : namespace\__add64($l7, $l30));
if ((!(($l28 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { continue 1; }
break;
}
break;
}
namespace\f45(1440726910, 1001);
namespace\__trap();
B747:
namespace\f52(1440726910, 650);
namespace\__trap();
B746:
namespace\f52(1440726910, 650);
namespace\__trap();
B745:
namespace\f48(1440726910, 650);
namespace\__trap();
B736:
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l25 = $l26;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l20 = $l23;
$l26 = $l25;
$l7 = $l9;
if (((($l7 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN)))) { goto B1164; }
$l22 = 0.0;
$l17 = 0;
$l8 = 1;
$l24 = $l13;
$l23 = $l20;
$l20 = $l31;
continue 3;
B1164:
namespace\__storeI64($l4 + 376, -5764607523034234880);
namespace\__storeI64($l4 + 368, $l27);
namespace\__storeI32($l4 + 364, 0);
namespace\__storeI32($l4 + 360, $l5);
F155::run(($l4 + 552) & 0xFFFFFFFF, ($l4 + 360) & 0xFFFFFFFF, $l7);
$t268 = namespace\__loadI64($l4 + 560);
$l9 = (\is_int($v64 = $l7 + $t268) ? $v64 : namespace\__add64($l7, $t268));
if (((($l9 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B1186; }
if (((($l27 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B1185; }
$l2 = ($l5 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t271 = namespace\__loadI328S($l2);
if (((($t271 >= 0x80000000 ? $t271 - 0x100000000 : $t271) <= namespace\__s32(4294967231)))) { goto B1184; }
if ((($l9 === $l27))) { goto B1197; }
$t274 = namespace\__loadI328S((($l5 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t274 >= 0x80000000 ? $t274 - 0x100000000 : $t274) <= namespace\__s32(4294967231)))) { goto B1183; }
B1197:
namespace\__storeI64($l4 + 352, -5764607523034234880);
namespace\__storeI32($l4 + 340, 0);
namespace\__storeI32($l4 + 336, $l2);
namespace\__storeI64($l4 + 344, (\is_int($v64 = $l9 - $l7) ? $v64 : namespace\__sub64($l9, $l7)));
$l25 = (F1697::run($l1, $l10, $l3, ($l4 + 336) & 0xFFFFFFFF));
if ((($l20 > $l25))) { goto B1182; }
if ((($l25 != $l25))) { goto B1182; }
$l23 = $l25;
if ((($l20 != $l25))) { goto B1181; }
$l23 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l25))[1]) & (\unpack('q', \pack('e', $l20))[1]))))[1];
goto B1181;
B1186:
namespace\f45(1440726910, 596);
namespace\__trap();
B1185:
namespace\f48(1440726910, 593);
namespace\__trap();
B1184:
namespace\f52(1440726910, 593);
namespace\__trap();
B1183:
namespace\f52(1440726910, 593);
namespace\__trap();
B1182:
$l23 = $l20;
B1181:
if (((($l7 | $l24) === 0))) { continue 1; }
break;
}
if ((($l19 > $l25))) { continue 1; }
if ((($l25 != $l25))) { continue 1; }
$l19 = (($l19 == $l25)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l25))[1]) & (\unpack('q', \pack('e', $l19))[1]))))[1]) : $l25;
continue 1;
}
break;
}
B603:
namespace\f48(1440726910, 485);
namespace\__trap();
B121:
$__bloodpdfEngineG0 = ($l4 + 688) & 0xFFFFFFFF;
}
}
